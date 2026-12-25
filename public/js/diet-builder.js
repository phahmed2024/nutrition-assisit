// public/js/diet-builder.js
console.log('🔵 DietBuilder: File loaded successfully from public/js!');

class DietBuilder {
    constructor(options = {}) {
        console.log('🔵 DietBuilder: Constructor started');
        console.log('🔵 DietBuilder: Options received:', options);

        this.visitId = options.visitId || 0;
        this.entryType = options.entryType || 'all_days';
        this.dietType = options.dietType || 'macro_nutrients';
        this.selectedDay = options.selectedDay || 1;
        this.dayNames = options.dayNames || {};
        this.meals = options.meals || {};
        this.targets = options.targets || {};
        this.servingCounts = options.servingCounts || {};
        this.foodsByCategory = options.foodsByCategory || {};
        this.csrfToken = options.csrfToken || '';
        this.currentFoods = [];
        this.selectedFood = null;
        this.selectedFoodId = null;
        this.activeMealTab = 1;
        this.exchangeItems = [];
        this.apiBase = '/api';
        this.isLoading = false;

        console.log('✅ DietBuilder: Instance created');
        this.init();
    }

    init() {
        console.log('📋 DietBuilder: init() called');
        this.setupEventListeners();
        this.loadFoods();
        this.updateDayIndicator();
        this.renderMeals();
        console.log('✅ DietBuilder: Initialization complete!');
    }

    setupEventListeners() {
        console.log('🎯 DietBuilder: Setting up event listeners...');

        // Day selection
        const daySelect = document.getElementById('dayNo');
        if (daySelect) {
            daySelect.addEventListener('change', () => {
                console.log('📅 Day changed to:', daySelect.value);
                this.selectedDay = parseInt(daySelect.value);
                this.loadFoods();
                this.updateDayIndicator();
            });
        }

        // Category selection
        const categorySelect = document.getElementById('foodCategoryId');
        if (categorySelect) {
            categorySelect.addEventListener('change', () => {
                const categoryId = categorySelect.value;
                console.log('📂 Category selected:', categoryId);

                this.clearSelectedFood();

                if (categoryId) {
                    this.loadExchangeItems(categoryId);
                    const searchInput = document.getElementById('exchangeListSearch');
                    if (searchInput) {
                        searchInput.disabled = false;
                        searchInput.placeholder = 'Type to search food...';
                        searchInput.value = '';
                        searchInput.focus();
                    }
                } else {
                    const searchInput = document.getElementById('exchangeListSearch');
                    if (searchInput) {
                        searchInput.disabled = true;
                        searchInput.placeholder = '-- First select category --';
                        searchInput.value = '';
                    }
                    document.getElementById('exchangeListItemId').value = '';
                }
            });
        }

        // Search input
        const searchInput = document.getElementById('exchangeListSearch');
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                const searchTerm = searchInput.value.trim();
                const categoryId = document.getElementById('foodCategoryId')?.value;

                if (searchTerm.length >= 1 && categoryId) {
                    this.filterExchangeItems(searchTerm);
                } else if (searchTerm.length === 0) {
                    this.displaySearchResults(this.exchangeItems);
                } else {
                    const resultsContainer = document.getElementById('searchResults');
                    if (resultsContainer) resultsContainer.classList.add('hidden');
                }
            });

            searchInput.addEventListener('change', () => {
                console.log('🔍 Search input changed to:', searchInput.value);
                this.handleSearchSelection();
            });

            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.handleSearchSelection();
                }
            });
        }

        // Close search results on click outside
        document.addEventListener('click', (e) => {
            const searchContainer = document.querySelector('#exchangeListSearch')?.closest('.relative');
            if (searchContainer && !searchContainer.contains(e.target)) {
                const resultsContainer = document.getElementById('searchResults');
                if (resultsContainer) resultsContainer.classList.add('hidden');
            }
        });

        console.log('✅ Event listeners setup complete!');
    }

    loadFoods() {
        console.log('📋 DietBuilder: loadFoods() called');
        const dayNo = this.getCurrentDay();
        const url = `/dietPlans/${this.visitId}/foods?day_no=${dayNo}`;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(response => response.json())
            .then(data => {
                console.log('📋 Foods loaded:', data);
                if (data.success) {
                    this.currentFoods = data.foods || [];
                    this.renderMeals();
                    this.updateTotals(data.totals, data.remaining);
                    this.updateRemainingServings(data.remaining);
                }
            })
            .catch(error => {
                console.error('Error loading foods:', error);
            });
    }

    loadExchangeItems(categoryId) {
        if (this.isLoading) return;

        console.log(`📂 loadExchangeItems() called with categoryId: ${categoryId}`);
        this.isLoading = true;

        const url = `${this.apiBase}/exchange-list-items?category_id=${categoryId}`;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(response => response.json())
            .then(data => {
                console.log('📂 Exchange items response:', data);
                this.isLoading = false;

                if (data.success) {
                    this.exchangeItems = data.items;
                    console.log(`✅ Loaded ${this.exchangeItems.length} exchange items`);
                    this.displaySearchResults(this.exchangeItems);
                    this.populateDatalist(this.exchangeItems);
                }
            })
            .catch(error => {
                console.error('Error loading exchange items:', error);
                this.isLoading = false;
            });
    }

    filterExchangeItems(searchTerm) {
        if (!this.exchangeItems || this.exchangeItems.length === 0) {
            return;
        }

        const filtered = this.exchangeItems.filter(item => {
            const nameMatch = item.name?.toLowerCase().includes(searchTerm.toLowerCase());
            const arNameMatch = item.ar_name?.toLowerCase().includes(searchTerm.toLowerCase());
            return nameMatch || arNameMatch;
        });

        console.log(`🔍 Filtered ${filtered.length} items`);
        this.displaySearchResults(filtered);
    }

    populateDatalist(items) {
        const datalist = document.getElementById('exchangeListOptions');
        if (!datalist) return;

        datalist.innerHTML = '';
        items.forEach(item => {
            const option = document.createElement('option');
            option.value = `${item.name} - ${item.ar_name || ''}`;
            option.dataset.id = item.id;
            datalist.appendChild(option);
        });
        console.log(`✅ Added ${items.length} items to datalist`);
    }

    displaySearchResults(items) {
        const resultsContainer = document.getElementById('searchResults');
        if (!resultsContainer) return;

        if (!items || items.length === 0) {
            resultsContainer.innerHTML = `
                <div class="px-4 py-3 text-gray-500 text-sm">
                    No foods found. Try a different search.
                </div>
            `;
            resultsContainer.classList.remove('hidden');
            return;
        }

        let html = '';
        items.forEach(item => {
            const doses = item.exchange_list_item_doses || [];
            const doseInfo = doses.map(d => `${d.amount} ${d.dose_form?.name || ''}`).join(', ');

            html += `
                <div class="px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100"
                     onclick="window.dietBuilder.selectExchangeItem(${item.id})">
                    <div class="font-semibold text-gray-800">${item.name} - ${item.ar_name || ''}</div>
                    <div class="text-sm text-gray-600 mt-1">
                        ${item.energy_kcal || 0} kcal | ${item.carb_factor || 0}g carbs | ${item.protein_factor || 0}g protein | ${item.fat_factor || 0}g fat
                        ${doseInfo ? ' | ' + doseInfo : ''}
                    </div>
                </div>
            `;
        });

        resultsContainer.innerHTML = html;
        resultsContainer.classList.remove('hidden');
    }

    // ============================================================
    // SELECT EXCHANGE ITEM - FIXED VERSION
    // ============================================================
    selectExchangeItem(itemId) {
        console.log(`🎯 selectExchangeItem() called with itemId: ${itemId}`);

        // Find the item
        let item = this.exchangeItems.find(i => i.id === itemId);

        if (!item) {
            const categoryId = document.getElementById('foodCategoryId')?.value;
            if (categoryId && this.foodsByCategory[categoryId]) {
                item = this.foodsByCategory[categoryId].find(i => i.id === itemId);
            }
        }

        if (!item) {
            console.warn(`⚠️ Item not found: ${itemId}`);
            this.showNotification('Food not found', 'error');
            return;
        }

        console.log('✅ Found item:', item);

        // Store the selected food
        this.selectedFood = item;
        this.selectedFoodId = item.id;

        // Update the search input
        const searchInput = document.getElementById('exchangeListSearch');
        if (searchInput) {
            searchInput.value = `${item.name} - ${item.ar_name || ''}`;
        }

        // ============================================================
        // CRITICAL: Set the hidden input value
        // ============================================================
        const hiddenSelect = document.getElementById('exchangeListItemId');
        if (hiddenSelect) {
            // Set the value
            hiddenSelect.value = item.id;
            console.log('✅ Hidden select set to:', hiddenSelect.value);

            // Also create a hidden input if it doesn't exist (backup method)
            let backupHidden = document.getElementById('selectedFoodIdBackup');
            if (!backupHidden) {
                backupHidden = document.createElement('input');
                backupHidden.type = 'hidden';
                backupHidden.id = 'selectedFoodIdBackup';
                backupHidden.name = 'selectedFoodIdBackup';
                document.getElementById('addFoodForm')?.appendChild(backupHidden);
            }
            backupHidden.value = item.id;
            console.log('✅ Backup hidden set to:', backupHidden.value);
        } else {
            console.error('❌ exchangeListItemId element not found!');
        }

        // Also store in form data attribute
        const addForm = document.getElementById('addFoodForm');
        if (addForm) {
            addForm.dataset.selectedFoodId = item.id;
            console.log('✅ Form data attribute set to:', addForm.dataset.selectedFoodId);
        }

        // Hide search results
        const resultsContainer = document.getElementById('searchResults');
        if (resultsContainer) {
            resultsContainer.classList.add('hidden');
        }

        // Display selected food info
        this.displaySelectedFood(item);

        console.log('✅ Food selected successfully!');
        console.log('📋 Final check - hidden value:', document.getElementById('exchangeListItemId')?.value);
        console.log('📋 Final check - backup value:', document.getElementById('selectedFoodIdBackup')?.value);
        console.log('📋 Final check - form data:', document.getElementById('addFoodForm')?.dataset?.selectedFoodId);
    }

    handleSearchSelection() {
        const searchInput = document.getElementById('exchangeListSearch');
        const searchValue = searchInput?.value || '';

        console.log(`🔍 Handling search selection: "${searchValue}"`);

        if (!searchValue) {
            return;
        }

        const item = this.exchangeItems.find(i => {
            const displayName = `${i.name} - ${i.ar_name || ''}`;
            return displayName === searchValue || i.name === searchValue || i.ar_name === searchValue;
        });

        if (item) {
            console.log('  ✅ Found item from datalist:', item);
            this.selectExchangeItem(item.id);
        } else {
            const partialMatch = this.exchangeItems.find(i =>
                i.name?.toLowerCase().includes(searchValue.toLowerCase()) ||
                i.ar_name?.toLowerCase().includes(searchValue.toLowerCase())
            );
            if (partialMatch) {
                console.log('  ✅ Found partial match:', partialMatch);
                this.selectExchangeItem(partialMatch.id);
            }
        }
    }

    displaySelectedFood(item) {
        console.log('📋 displaySelectedFood() called with item:', item);

        const container = document.getElementById('selectedFoodInfo');
        if (!container) return;

        container.classList.remove('hidden');
        document.getElementById('selectedFoodName').textContent = item.name || '';
        document.getElementById('selectedFoodArabicName').textContent = item.ar_name || '';

        const dosesList = document.getElementById('doseFormsList');
        if (dosesList) {
            let doseHtml = '';
            if (item.exchange_list_item_doses && item.exchange_list_item_doses.length > 0) {
                item.exchange_list_item_doses.forEach(dose => {
                    doseHtml += `
                        <span class="px-2 py-1 bg-gray-100 rounded text-xs">
                            ${dose.amount} ${dose.dose_form?.name || ''}
                        </span>
                    `;
                });
            } else {
                doseHtml = '<span class="text-gray-500 text-xs">No dose forms available</span>';
            }
            dosesList.innerHTML = doseHtml;
        }

        const nutritionInfo = document.getElementById('foodNutritionInfo');
        if (nutritionInfo) {
            nutritionInfo.textContent = `${item.energy_kcal || 0} kcal | ${item.carb_factor || 0}g carbs | ${item.protein_factor || 0}g protein | ${item.fat_factor || 0}g fat`;
        }

        // Make sure hidden select is set (again)
        const hiddenSelect = document.getElementById('exchangeListItemId');
        if (hiddenSelect) {
            hiddenSelect.value = item.id;
            console.log('✅ Hidden select set to:', hiddenSelect.value);
        }

        console.log('✅ Food display updated');
    }

    clearSelectedFood() {
        this.selectedFood = null;
        this.selectedFoodId = null;

        const container = document.getElementById('selectedFoodInfo');
        if (container) container.classList.add('hidden');

        document.getElementById('exchangeListSearch').value = '';
        document.getElementById('exchangeListItemId').value = '';

        const backup = document.getElementById('selectedFoodIdBackup');
        if (backup) backup.value = '';

        const addForm = document.getElementById('addFoodForm');
        if (addForm) addForm.dataset.selectedFoodId = '';

        console.log('✅ Cleared selected food');
    }

    // ============================================================
    // ADD FOOD - FIXED VERSION
    // ============================================================
    addFood() {
        console.log('🔵 addFood() called');

        // Get form elements
        const hiddenSelect = document.getElementById('exchangeListItemId');
        const searchInput = document.getElementById('exchangeListSearch');
        const quantInput = document.getElementById('quant');
        const mealSelect = document.getElementById('mealId');
        const addForm = document.getElementById('addFoodForm');
        const backupHidden = document.getElementById('selectedFoodIdBackup');

        // Debug: Log all values
        console.log('📋 Form values:');
        console.log('  - hiddenSelect.value:', hiddenSelect?.value || 'EMPTY');
        console.log('  - backupHidden.value:', backupHidden?.value || 'EMPTY');
        console.log('  - formData.selectedFoodId:', addForm?.dataset?.selectedFoodId || 'EMPTY');
        console.log('  - searchInput.value:', searchInput?.value || 'EMPTY');
        console.log('  - quant:', quantInput?.value || 'EMPTY');
        console.log('  - meal:', mealSelect?.value || 'EMPTY');

        // ============================================================
        // Get the food ID from multiple sources
        // ============================================================
        let exchangeItemId = hiddenSelect?.value;

        // If hidden is empty, try backup
        if (!exchangeItemId || exchangeItemId === '') {
            exchangeItemId = backupHidden?.value;
            console.log('📋 Got food ID from backup:', exchangeItemId);
        }

        // If still empty, try form data
        if (!exchangeItemId || exchangeItemId === '') {
            exchangeItemId = addForm?.dataset?.selectedFoodId;
            console.log('📋 Got food ID from form data:', exchangeItemId);
        }

        // If still empty, try to find from search input
        if ((!exchangeItemId || exchangeItemId === '') && searchInput) {
            const searchValue = searchInput.value;
            const foundItem = this.exchangeItems.find(i => {
                const displayName = `${i.name} - ${i.ar_name || ''}`;
                return displayName === searchValue || i.name === searchValue || i.ar_name === searchValue;
            });
            if (foundItem) {
                exchangeItemId = foundItem.id;
                console.log('📋 Got food ID from search value:', exchangeItemId);
                // Update all sources
                if (hiddenSelect) hiddenSelect.value = exchangeItemId;
                if (backupHidden) backupHidden.value = exchangeItemId;
                if (addForm) addForm.dataset.selectedFoodId = exchangeItemId;
            }
        }

        // VALIDATE: Food is selected
        if (!exchangeItemId || exchangeItemId === '' || exchangeItemId === '0') {
            console.warn('⚠️ No food selected!');
            console.log('📋 All sources checked:');
            console.log('  - hiddenSelect:', hiddenSelect?.value || 'EMPTY');
            console.log('  - backupHidden:', backupHidden?.value || 'EMPTY');
            console.log('  - formData:', addForm?.dataset?.selectedFoodId || 'EMPTY');

            this.showNotification('⚠️ Please select a food from the search results', 'error');
            if (searchInput) {
                searchInput.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                searchInput.focus();
                setTimeout(() => {
                    searchInput.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                }, 3000);
            }
            return;
        }

        // VALIDATE: Meal is selected
        const mealId = parseInt(mealSelect?.value);
        if (!mealId || isNaN(mealId) || mealId === 0) {
            console.warn('⚠️ No meal selected!');
            this.showNotification('⚠️ Please select a meal', 'error');
            if (mealSelect) {
                mealSelect.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                mealSelect.focus();
                setTimeout(() => {
                    mealSelect.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                }, 3000);
            }
            return;
        }

        // VALIDATE: Quantity is valid
        const quant = parseFloat(quantInput?.value);
        if (!quant || isNaN(quant) || quant < 0.5) {
            console.warn('⚠️ Invalid quantity!');
            this.showNotification('⚠️ Please enter a valid quantity (minimum 0.5)', 'error');
            if (quantInput) {
                quantInput.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                quantInput.focus();
                setTimeout(() => {
                    quantInput.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                }, 3000);
            }
            return;
        }

        // All validations passed
        console.log('✅ All validations passed! Food ID:', exchangeItemId);

        const dayNo = this.getCurrentDay();
        const data = {
            exchange_list_item_id: parseInt(exchangeItemId),
            quant: quant,
            meal_id: mealId,
            day_no: dayNo
        };

        console.log('📤 Sending data:', data);

        fetch(`/dietPlans/${this.visitId}/add-food`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => response.json())
            .then(result => {
                console.log('📥 Response:', result);
                if (result.success) {
                    this.showNotification('✅ ' + result.message, 'success');
                    this.loadFoods();
                    if (quantInput) quantInput.value = 1;
                    this.clearSelectedFood();
                    console.log('✅ Food added successfully!');
                } else {
                    this.showNotification('❌ ' + result.message, 'error');
                }
            })
            .catch(error => {
                console.error('❌ Error:', error);
                this.showNotification('❌ Failed to add food', 'error');
            });
    }

    // ============================================================
    // REMOVE FOOD
    // ============================================================
    removeFood(foodId) {
        console.log('📋 removeFood() called', foodId);
        if (!confirm('Remove this food?')) return;

        const dayNo = this.getCurrentDay();
        const url = `/dietPlans/${this.visitId}/remove-food/${foodId}?day_no=${dayNo}`;

        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    this.loadFoods();
                    this.showNotification('✅ Food removed successfully!', 'success');
                } else {
                    this.showNotification('❌ ' + result.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error removing food:', error);
            });
    }

    // ============================================================
    // RENDER MEALS
    // ============================================================
    renderMeals() {
        console.log('📋 renderMeals() called');
        const meals = this.groupByMeal(this.currentFoods);

        Object.keys(meals).forEach(mealId => {
            this.renderMealTable(parseInt(mealId), meals[mealId]);
        });
    }

    groupByMeal(foods) {
        const grouped = {};
        Object.keys(this.meals).forEach(mealId => {
            grouped[mealId] = [];
        });

        foods.forEach(food => {
            const mealId = food.meal_id.toString();
            if (grouped[mealId]) {
                grouped[mealId].push(food);
            }
        });

        return grouped;
    }

    renderMealTable(mealId, foods) {
        const tbody = document.getElementById(`meal-body-${mealId}`);
        if (!tbody) return;

        if (foods.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-gray-500 py-4">No foods added yet</td></tr>';
            return;
        }

        let html = '';
        let totals = { calories: 0, carb: 0, protein: 0, fat: 0 };

        foods.forEach(food => {
            const factor = food.quant || 1;
            const cal = (food.calories_per_unit || 0) * factor;
            const carb = (food.carb_per_unit || 0) * factor;
            const protein = (food.protein_per_unit || 0) * factor;
            const fat = (food.fat_per_unit || 0) * factor;

            totals.calories += cal;
            totals.carb += carb;
            totals.protein += protein;
            totals.fat += fat;

            const allDaysBadge = food.day_no == 0
                ? '<span class="ml-1 text-xs bg-green-100 text-green-800 px-1 py-0.5 rounded">(All Days)</span>'
                : '';

            html += `
                <tr>
                    <td class="border px-2 py-1">${food.name || ''} - ${food.ar_name || ''} ${allDaysBadge}</td>
                    <td class="border px-2 py-1 text-center">${food.quant}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(cal)}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(carb)}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(protein)}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(fat)}</td>
                    <td class="border px-2 py-1 text-center">
                        <button onclick="window.dietBuilder.removeFood('${food.id}')" 
                                class="text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;

        document.getElementById(`meal-total-cal-${mealId}`).textContent = Math.round(totals.calories);
        document.getElementById(`meal-total-carb-${mealId}`).textContent = Math.round(totals.carb);
        document.getElementById(`meal-total-protein-${mealId}`).textContent = Math.round(totals.protein);
        document.getElementById(`meal-total-fat-${mealId}`).textContent = Math.round(totals.fat);
    }

    // ============================================================
    // UPDATE TOTALS
    // ============================================================
 updateTotals(totals, remaining) {
    console.log('📋 DietBuilder: updateTotals() called', totals);
    
    if (totals) {
        // Update current values (used)
        const elements = {
            'currentCalories': Math.round(totals.calories || 0),
            'currentCarbs': Math.round(totals.carb || 0),
            'currentProtein': Math.round(totals.protein || 0),
            'currentFat': Math.round(totals.fat || 0),
            'currentFiber': Math.round(totals.fiber || 0)
        };
        
        Object.entries(elements).forEach(([id, value]) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        });
        
        // Update progress bars
        const targets = this.targets;
        const progressBars = {
            'caloriesProgress': (totals.calories || 0) / (targets.calories || 1),
            'carbsProgress': (totals.carb || 0) / (targets.carb || 1),
            'proteinProgress': (totals.protein || 0) / (targets.protein || 1),
            'fatProgress': (totals.fat || 0) / (targets.fat || 1),
            'fiberProgress': (totals.fiber || 0) / (targets.fiber || 1)
        };
        
        Object.entries(progressBars).forEach(([id, value]) => {
            const el = document.getElementById(id);
            if (el) {
                const percentage = Math.min(100, value * 100);
                el.style.width = `${percentage}%`;
                
                // Change color if exceeded
                const colors = {
                    'caloriesProgress': 'bg-blue-600',
                    'carbsProgress': 'bg-green-600',
                    'proteinProgress': 'bg-purple-600',
                    'fatProgress': 'bg-yellow-600',
                    'fiberProgress': 'bg-indigo-600'
                };
                
                if (value > 1) {
                    el.classList.remove(colors[id] || 'bg-blue-600');
                    el.classList.add('bg-red-600');
                } else {
                    el.classList.remove('bg-red-600');
                    el.classList.add(colors[id] || 'bg-blue-600');
                }
            }
        });
    }
    
    // Update remaining values (what's left)
    if (remaining) {
        const remainingElements = {
            'remainingCalories': Math.round(remaining.calories || 0),
            'remainingCarbs': Math.round(remaining.carb || 0),
            'remainingProtein': Math.round(remaining.protein || 0),
            'remainingFat': Math.round(remaining.fat || 0),
            'remainingFiber': Math.round(remaining.fiber || 0)
        };
        
        Object.entries(remainingElements).forEach(([id, value]) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        });
    }
    
    // Update remaining servings (only for exchange_list type)
    if (this.dietType === 'exchange_lists' && remaining && remaining.servings) {
        this.updateRemainingServings(remaining);
    }
}

updateRemainingServings(remaining) {
    console.log('📋 DietBuilder: updateRemainingServings() called', remaining);
    
    if (!remaining) return;
    
    // Update by category
    if (remaining.servings_by_category) {
        Object.entries(remaining.servings_by_category).forEach(([categoryId, value]) => {
            const el = document.getElementById(`remainingServing_${categoryId}`);
            if (el) el.textContent = Math.round(value);
        });
    }
    
    // Update exchange type servings (remaining)
    if (remaining.servings) {
        const servingElements = {
            'starch': 'remainingStarch',
            'veg': 'remainingVeg',
            'fruits': 'remainingFruits',
            'legumes': 'remainingLegumes',
            'meat': 'remainingMeat',
            'milk': 'remainingMilk',
            'fat': 'remainingFat'
        };
        
        Object.entries(servingElements).forEach(([key, id]) => {
            const el = document.getElementById(id);
            if (el && remaining.servings[key] !== undefined) {
                el.textContent = Math.round(remaining.servings[key]);
            }
        });
    }
}

    toggleDietTypeSections() {
        const isExchangeList = this.dietType === 'exchange_lists';
        const isMacro = this.dietType === 'macro_nutrients';

        // Show/hide macro nutrients section
        const macroSection = document.getElementById('macroNutrientsSection');
        if (macroSection) {
            macroSection.style.display = isMacro ? 'block' : 'none';
        }

        // Show/hide servings section
        const servingsSection = document.getElementById('servingsSection');
        if (servingsSection) {
            servingsSection.style.display = isExchangeList ? 'block' : 'none';
        }

        // Show/hide the serving units table in the add form
        const servingUnits = document.getElementById('servingUnits');
        if (servingUnits) {
            servingUnits.style.display = isExchangeList ? 'block' : 'none';
        }
    }

    getCurrentDay() {
        const daySelect = document.getElementById('dayNo');
        return daySelect ? parseInt(daySelect.value) : this.selectedDay;
    }

    updateDayIndicator() {
        const indicator = document.getElementById('dayIndicator');
        if (!indicator) return;

        const dayNo = this.getCurrentDay();

        if (this.entryType === 'all_days') {
            indicator.innerHTML = `
                <span class="text-green-800 font-semibold">Showing foods for: All Week Days</span>
            `;
        } else {
            const dayName = this.dayNames[dayNo] || `Day ${dayNo}`;
            indicator.innerHTML = `
                <span class="text-blue-800 font-semibold">Showing foods for: ${dayName}</span>
                <button type="button" onclick="window.dietBuilder.showAllDaysModal()" 
                        class="ml-2 text-sm text-blue-600 hover:text-blue-800 underline">
                    View All Days
                </button>
            `;
        }
    }

    switchMealTab(mealId) {
        this.activeMealTab = mealId;

        document.querySelectorAll('.meal-tab').forEach(tab => {
            tab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
        });
        const activeTab = document.querySelector(`.meal-tab[data-meal="${mealId}"]`);
        if (activeTab) {
            activeTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
        }

        document.querySelectorAll('.meal-table').forEach(table => {
            table.classList.add('hidden');
        });
        const mealTable = document.getElementById(`meal-${mealId}`);
        if (mealTable) {
            mealTable.classList.remove('hidden');
        }
    }

    clearCurrentDay() {
        const dayNo = this.getCurrentDay();
        const dayName = this.entryType === 'all_days' ? 'All Days' : (this.dayNames[dayNo] || `Day ${dayNo}`);
        const count = this.currentFoods.length;

        if (count === 0) {
            this.showNotification(`No foods to clear for ${dayName}`, 'info');
            return;
        }

        if (!confirm(`⚠️ Are you sure you want to clear ALL foods for ${dayName}? (${count} items)`)) {
            return;
        }

        const url = `/dietPlans/${this.visitId}/clear-day?day_no=${dayNo}`;

        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    this.showNotification(result.message, 'success');
                    this.loadFoods();
                } else {
                    this.showNotification(result.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error clearing foods:', error);
            });
    }

    showAllDaysModal() {
        const modal = document.getElementById('allDaysModal');
        if (modal) modal.classList.remove('hidden');
    }

    closeAllDaysModal() {
        const modal = document.getElementById('allDaysModal');
        if (modal) modal.classList.add('hidden');
    }

    showCopyModal() {
        const modal = document.getElementById('copyModal');
        if (modal) modal.classList.remove('hidden');
    }

    closeCopyModal() {
        const modal = document.getElementById('copyModal');
        if (modal) modal.classList.add('hidden');
    }

    copyMealFoods() {
        const sourceMealId = parseInt(document.getElementById('sourceMealId').value);
        const targetMealId = parseInt(document.getElementById('targetMealId').value);
        const replaceExisting = document.getElementById('replaceExisting').checked;
        const dayNo = this.getCurrentDay();

        if (sourceMealId === targetMealId) {
            this.showNotification('Source and target meals cannot be the same', 'error');
            return;
        }

        const data = {
            source_meal_id: sourceMealId,
            target_meal_id: targetMealId,
            day_no: dayNo,
            replace_existing: replaceExisting
        };

        fetch(`/dietPlans/${this.visitId}/copy-meal`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    this.showNotification(result.message, 'success');
                    this.loadFoods();
                    this.closeCopyModal();
                } else {
                    this.showNotification(result.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error copying meal:', error);
            });
    }

    completeDietPlan() {
        const totalFoods = this.currentFoods.length;

        if (totalFoods === 0) {
            this.showNotification('Please add at least one food before completing', 'error');
            return;
        }

        if (!confirm(`Are you sure you want to complete the diet plan? (${totalFoods} foods will be saved)`)) {
            return;
        }

        fetch(`/dietPlans/${this.visitId}/complete`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    this.showNotification(result.message, 'success');
                    if (result.redirect_url) {
                        window.location.href = result.redirect_url;
                    }
                } else {
                    this.showNotification(result.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error completing diet plan:', error);
            });
    }

    showNotification(message, type = 'success') {
        const colors = {
            success: 'bg-green-500',
            error: 'bg-red-500',
            info: 'bg-blue-500',
            warning: 'bg-yellow-500'
        };

        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 ${colors[type] || 'bg-gray-500'} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-500 transform translate-x-full`;
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => notification.classList.remove('translate-x-full'), 100);
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => notification.remove(), 500);
        }, 3000);
    }
}

// Make DietBuilder globally available
window.DietBuilder = DietBuilder;
console.log('✅ DietBuilder class registered globally!');