// resources/js/diet-builder.js
  console.log('🔵 DietBuilder: Constructor started');
class DietBuilder {
    constructor(options = {}) {
        
        console.log('🔵 DietBuilder: Options received:', options);
        this.visitId = options.visitId;
        this.entryType = options.entryType;
        this.dietType = options.dietType;
        this.selectedDay = options.selectedDay || 1;
        this.dayNames = options.dayNames || {};
        this.meals = options.meals || {};
        this.targets = options.targets || {};
        this.servingCounts = options.servingCounts || {};
        this.foodsByCategory = options.foodsByCategory || {};
        this.csrfToken = options.csrfToken;
        this.currentFoods = [];
        this.selectedFood = null;
        this.activeMealTab = 1;
        this.exchangeItems = [];

        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadFoods();
        this.updateDayIndicator();
        this.renderMeals();
    }

    setupEventListeners() {
        // Day selection
        const daySelect = document.getElementById('dayNo');
        if (daySelect) {
            daySelect.addEventListener('change', () => {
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
                if (categoryId) {
                    this.loadExchangeItems(categoryId);
                    document.getElementById('exchangeListSearch').disabled = false;
                    document.getElementById('exchangeListSearch').placeholder = 'Type to search food...';
                } else {
                    document.getElementById('exchangeListSearch').disabled = true;
                    document.getElementById('exchangeListSearch').placeholder = '-- First select category --';
                    document.getElementById('exchangeListSearch').value = '';
                    this.clearSelectedFood();
                }
            });
        }

        // Exchange list search with debounce
        let searchTimeout;
        const searchInput = document.getElementById('exchangeListSearch');
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimeout);
                const searchTerm = searchInput.value.trim();
                const categoryId = document.getElementById('foodCategoryId').value;

                if (searchTerm.length >= 2 && categoryId) {
                    searchTimeout = setTimeout(() => {
                        this.searchExchangeItems(categoryId, searchTerm);
                    }, 300);
                } else {
                    document.getElementById('searchResults').classList.add('hidden');
                }
            });
        }

        // Close search results on click outside
        document.addEventListener('click', (e) => {
            const searchContainer = document.querySelector('#exchangeListSearch')?.closest('.relative');
            if (searchContainer && !searchContainer.contains(e.target)) {
                document.getElementById('searchResults').classList.add('hidden');
            }
        });

        // Enter key for search
        if (searchInput) {
            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const firstResult = document.querySelector('#searchResults .cursor-pointer');
                    if (firstResult) {
                        firstResult.click();
                    }
                }
            });
        }
    }

    getCurrentDay() {
        const daySelect = document.getElementById('dayNo');
        return daySelect ? parseInt(daySelect.value) : this.selectedDay;
    }

    loadFoods() {
        const dayNo = this.getCurrentDay();
        const url = `/diet-plans/${this.visitId}/foods?day_no=${dayNo}`;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.currentFoods = data.foods || [];
                this.renderMeals();
                this.updateTotals(data.totals, data.remaining);
                this.updateRemainingServings(data.remaining);
            }
        })
        .catch(error => {
            console.error('Error loading foods:', error);
            this.showNotification('Failed to load foods', 'error');
        });
    }

    loadExchangeItems(categoryId) {
        const url = `/api/exchange-list-items?category_id=${categoryId}`;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.exchangeItems = data.items;
            }
        })
        .catch(error => console.error('Error loading exchange items:', error));
    }

    searchExchangeItems(categoryId, searchTerm) {
        const url = `/api/exchange-list-items?category_id=${categoryId}&search=${encodeURIComponent(searchTerm)}`;

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.items.length > 0) {
                this.displaySearchResults(data.items);
            } else {
                document.getElementById('searchResults').classList.add('hidden');
            }
        })
        .catch(error => console.error('Error searching items:', error));
    }

    displaySearchResults(items) {
        const resultsContainer = document.getElementById('searchResults');
        if (!resultsContainer) return;

        if (items.length === 0) {
            resultsContainer.classList.add('hidden');
            return;
        }

        let html = '';
        items.forEach(item => {
            const doses = item.exchange_list_item_doses || [];
            const doseInfo = doses.map(d => `${d.amount} ${d.dose_form?.name || ''}`).join(', ');

            // Get exchange serving info
            const exchangeTypes = [];
            if (item.starch_serv_count > 0) exchangeTypes.push(`Starch: ${item.starch_serv_count}`);
            if (item.veg_serv_count > 0) exchangeTypes.push(`Veg: ${item.veg_serv_count}`);
            if (item.fruits_serv_count > 0) exchangeTypes.push(`Fruits: ${item.fruits_serv_count}`);
            if (item.legumes_serv_count > 0) exchangeTypes.push(`Legumes: ${item.legumes_serv_count}`);
            if (item.meat_serv_count > 0) exchangeTypes.push(`Meat: ${item.meat_serv_count}`);
            if (item.milk_serv_count > 0) exchangeTypes.push(`Milk: ${item.milk_serv_count}`);
            if (item.fat_serv_count > 0) exchangeTypes.push(`Fat: ${item.fat_serv_count}`);

            const exchangeInfo = exchangeTypes.length > 0 ? ' | ' + exchangeTypes.join(', ') : '';

            html += `
                <div class="px-4 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100"
                     onclick="window.dietBuilder.selectExchangeItem(${item.id})">
                    <div class="font-semibold">${this.escapeHtml(item.name)} - ${this.escapeHtml(item.ar_name || '')}</div>
                    <div class="text-sm text-gray-600">
                        ${item.energy_kcal || 0} kcal | ${item.carb_factor || 0}g carbs | ${item.protein_factor || 0}g protein | ${item.fat_factor || 0}g fat
                        ${doseInfo ? ' | ' + doseInfo : ''}
                        ${exchangeInfo}
                    </div>
                </div>
            `;
        });

        resultsContainer.innerHTML = html;
        resultsContainer.classList.remove('hidden');
    }

    selectExchangeItem(itemId) {
        const item = this.exchangeItems.find(i => i.id === itemId);

        if (item) {
            document.getElementById('exchangeListSearch').value = `${item.name} - ${item.ar_name || ''}`;
            document.getElementById('exchangeListItemId').value = item.id;
            document.getElementById('searchResults').classList.add('hidden');

            this.displaySelectedFood(item);
        }
    }

    displaySelectedFood(item) {
        this.selectedFood = item;
        const container = document.getElementById('selectedFoodInfo');
        const nameEl = document.getElementById('selectedFoodName');
        const arNameEl = document.getElementById('selectedFoodArabicName');
        const dosesList = document.getElementById('doseFormsList');
        const nutritionInfo = document.getElementById('foodNutritionInfo');

        if (!container) return;

        container.classList.remove('hidden');
        nameEl.textContent = item.name || '';
        arNameEl.textContent = item.ar_name || '';

        // Show dose forms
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

        // Show nutrition info
        let exchangeInfo = '';
        if (this.dietType === 'exchange_list') {
            const exchanges = [];
            if (item.starch_serv_count > 0) exchanges.push(`Starch: ${item.starch_serv_count}`);
            if (item.veg_serv_count > 0) exchanges.push(`Veg: ${item.veg_serv_count}`);
            if (item.fruits_serv_count > 0) exchanges.push(`Fruits: ${item.fruits_serv_count}`);
            if (item.legumes_serv_count > 0) exchanges.push(`Legumes: ${item.legumes_serv_count}`);
            if (item.meat_serv_count > 0) exchanges.push(`Meat: ${item.meat_serv_count}`);
            if (item.milk_serv_count > 0) exchanges.push(`Milk: ${item.milk_serv_count}`);
            if (item.fat_serv_count > 0) exchanges.push(`Fat: ${item.fat_serv_count}`);
            exchangeInfo = exchanges.length > 0 ? ' | ' + exchanges.join(', ') : '';
        }

        nutritionInfo.textContent = `${item.energy_kcal || 0} kcal | ${item.carb_factor || 0}g carbs | ${item.protein_factor || 0}g protein | ${item.fat_factor || 0}g fat${exchangeInfo}`;
    }

    clearSelectedFood() {
        this.selectedFood = null;
        const container = document.getElementById('selectedFoodInfo');
        if (container) container.classList.add('hidden');
        document.getElementById('exchangeListSearch').value = '';
        document.getElementById('exchangeListItemId').value = '';
    }

    addFood() {
        const exchangeItemId = document.getElementById('exchangeListItemId').value;
        const quant = parseFloat(document.getElementById('quant').value);
        const mealId = parseInt(document.getElementById('mealId').value);
        const dayNo = this.getCurrentDay();

        if (!exchangeItemId) {
            this.showNotification('Please select a food', 'error');
            return;
        }

        if (!mealId) {
            this.showNotification('Please select a meal', 'error');
            return;
        }

        if (!quant || quant < 0.5) {
            this.showNotification('Please enter a valid quantity (minimum 0.5)', 'error');
            return;
        }

        const data = {
            exchange_list_item_id: exchangeItemId,
            quant: quant,
            meal_id: mealId,
            day_no: dayNo
        };

        fetch(`/diet-plans/${this.visitId}/add-food`, {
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
                document.getElementById('quant').value = 1;
                this.clearSelectedFood();
            } else {
                this.showNotification(result.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error adding food:', error);
            this.showNotification('Failed to add food', 'error');
        });
    }

    removeFood(foodId) {
        if (!confirm('Remove this food?')) return;

        const dayNo = this.getCurrentDay();
        const url = `/diet-plans/${this.visitId}/remove-food/${foodId}?day_no=${dayNo}`;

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
            console.error('Error removing food:', error);
            this.showNotification('Failed to remove food', 'error');
        });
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

        const url = `/diet-plans/${this.visitId}/clear-day?day_no=${dayNo}`;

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
            this.showNotification('Failed to clear foods', 'error');
        });
    }

    clearAllFoods() {
        if (!confirm('⚠️ Are you sure you want to clear ALL foods from ALL days? This action cannot be undone!')) {
            return;
        }

        const url = `/diet-plans/${this.visitId}/clear-all`;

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
            console.error('Error clearing all foods:', error);
            this.showNotification('Failed to clear all foods', 'error');
        });
    }

    renderMeals() {
        const dayNo = this.getCurrentDay();
        const dayFoods = this.currentFoods;
        const grouped = this.groupByMeal(dayFoods);

        Object.keys(grouped).forEach(mealId => {
            this.renderMealTable(parseInt(mealId), grouped[mealId]);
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

            // Show exchange servings if in exchange list mode
            let exchangeInfo = '';
            if (this.dietType === 'exchange_list' && food.servings) {
                const servings = [];
                if (food.servings.starch_serv_count > 0) servings.push(`Starch: ${(food.servings.starch_serv_count * factor).toFixed(1)}`);
                if (food.servings.veg_serv_count > 0) servings.push(`Veg: ${(food.servings.veg_serv_count * factor).toFixed(1)}`);
                if (food.servings.fruits_serv_count > 0) servings.push(`Fruits: ${(food.servings.fruits_serv_count * factor).toFixed(1)}`);
                if (food.servings.legumes_serv_count > 0) servings.push(`Legumes: ${(food.servings.legumes_serv_count * factor).toFixed(1)}`);
                if (food.servings.meat_serv_count > 0) servings.push(`Meat: ${(food.servings.meat_serv_count * factor).toFixed(1)}`);
                if (food.servings.milk_serv_count > 0) servings.push(`Milk: ${(food.servings.milk_serv_count * factor).toFixed(1)}`);
                if (food.servings.fat_serv_count > 0) servings.push(`Fat: ${(food.servings.fat_serv_count * factor).toFixed(1)}`);

                if (servings.length > 0) {
                    exchangeInfo = `<div class="text-xs text-gray-500">${servings.join(' | ')}</div>`;
                }
            }

            html += `
                <tr>
                    <td class="border px-2 py-1">
                        <div>${this.escapeHtml(food.name)} - ${this.escapeHtml(food.ar_name)} ${allDaysBadge}</div>
                        ${exchangeInfo}
                    </td>
                    <td class="border px-2 py-1 text-center">${food.quant}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(cal)}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(carb)}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(protein)}</td>
                    <td class="border px-2 py-1 text-right">${Math.round(fat)}</td>
                    <td class="border px-2 py-1 text-center">
                        <button onclick="window.dietBuilder.removeFood('${food.id}')"
                                class="text-red-600 hover:text-red-800 text-sm">Remove</button>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;

        // Update totals in footer
        document.getElementById(`meal-total-cal-${mealId}`).textContent = Math.round(totals.calories);
        document.getElementById(`meal-total-carb-${mealId}`).textContent = Math.round(totals.carb);
        document.getElementById(`meal-total-protein-${mealId}`).textContent = Math.round(totals.protein);
        document.getElementById(`meal-total-fat-${mealId}`).textContent = Math.round(totals.fat);
    }

    switchMealTab(mealId) {
        this.activeMealTab = mealId;

        // Update tab styling
        document.querySelectorAll('.meal-tab').forEach(tab => {
            tab.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
        });
        const activeTab = document.querySelector(`.meal-tab[data-meal="${mealId}"]`);
        if (activeTab) {
            activeTab.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
        }

        // Show selected meal table
        document.querySelectorAll('.meal-table').forEach(table => {
            table.classList.add('hidden');
        });
        const mealTable = document.getElementById(`meal-${mealId}`);
        if (mealTable) {
            mealTable.classList.remove('hidden');
        }
    }

    updateTotals(totals, remaining) {
        if (!totals) return;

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
                if (value > 1) {
                    el.classList.remove('bg-blue-600', 'bg-green-600', 'bg-purple-600', 'bg-yellow-600', 'bg-indigo-600');
                    el.classList.add('bg-red-600');
                } else {
                    const colors = {
                        'caloriesProgress': 'bg-blue-600',
                        'carbsProgress': 'bg-green-600',
                        'proteinProgress': 'bg-purple-600',
                        'fatProgress': 'bg-yellow-600',
                        'fiberProgress': 'bg-indigo-600'
                    };
                    el.classList.remove('bg-red-600');
                    el.classList.add(colors[id] || 'bg-blue-600');
                }
            }
        });

        // Update remaining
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
    }

    updateRemainingServings(remaining) {
        if (!remaining || !remaining.servings_by_category) return;

        Object.entries(remaining.servings_by_category).forEach(([categoryId, value]) => {
            const el = document.getElementById(`remainingServing_${categoryId}`);
            if (el) el.textContent = Math.round(value);
        });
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
            const dayNameEl = document.getElementById('currentDayName');
            if (dayNameEl) dayNameEl.textContent = dayName;

            indicator.innerHTML = `
                <span class="text-blue-800 font-semibold">Showing foods for: ${dayName}</span>
                <button type="button" onclick="window.dietBuilder.showAllDaysModal()"
                        class="ml-2 text-sm text-blue-600 hover:text-blue-800 underline">
                    View All Days
                </button>
            `;
        }
    }

    showAllDaysModal() {
        const modal = document.getElementById('allDaysModal');
        if (modal) {
            modal.classList.remove('hidden');
            this.populateAllDaysModal();
        }
    }

    closeAllDaysModal() {
        const modal = document.getElementById('allDaysModal');
        if (modal) modal.classList.add('hidden');
    }

    populateAllDaysModal() {
        const tbody = document.getElementById('allDaysModalBody');
        if (!tbody) return;

        const allFoods = this.currentFoods;
        const mealNames = {
            1: 'Breakfast',
            2: 'Snack 1',
            3: 'Lunch',
            4: 'Snack 2',
            5: 'Dinner'
        };

        // Group by day
        const grouped = {};
        allFoods.forEach(food => {
            const dayKey = food.day_no === 0 ? 'All Days' : (this.dayNames[food.day_no] || `Day ${food.day_no}`);
            if (!grouped[dayKey]) grouped[dayKey] = {};
            if (!grouped[dayKey][food.meal_id]) grouped[dayKey][food.meal_id] = [];
            grouped[dayKey][food.meal_id].push(food);
        });

        // Sort days
        const sortedDays = Object.keys(grouped).sort((a, b) => {
            if (a === 'All Days') return -1;
            if (b === 'All Days') return 1;
            const dayOrder = {
                'Saturday': 1,
                'Sunday': 2,
                'Monday': 3,
                'Tuesday': 4,
                'Wednesday': 5,
                'Thursday': 6,
                'Friday': 7
            };
            return (dayOrder[a] || 0) - (dayOrder[b] || 0);
        });

        let html = '';
        sortedDays.forEach(day => {
            const meals = grouped[day];
            for (let mealId = 1; mealId <= 5; mealId++) {
                if (!meals[mealId]) continue;
                meals[mealId].forEach(food => {
                    const factor = food.quant || 1;
                    const cal = (food.calories_per_unit || 0) * factor;
                    const carb = (food.carb_per_unit || 0) * factor;
                    const protein = (food.protein_per_unit || 0) * factor;
                    const fat = (food.fat_per_unit || 0) * factor;

                    html += `
                        <tr>
                            <td class="border px-2 py-1">${day}</td>
                            <td class="border px-2 py-1">${mealNames[mealId] || ''}</td>
                            <td class="border px-2 py-1">${this.escapeHtml(food.name)} - ${this.escapeHtml(food.ar_name || '')}</td>
                            <td class="border px-2 py-1 text-center">${food.quant}</td>
                            <td class="border px-2 py-1 text-right">${Math.round(cal)}</td>
                            <td class="border px-2 py-1 text-right">${Math.round(carb)}</td>
                            <td class="border px-2 py-1 text-right">${Math.round(protein)}</td>
                            <td class="border px-2 py-1 text-right">${Math.round(fat)}</td>
                            <td class="border px-2 py-1 text-center">
                                <button onclick="window.dietBuilder.removeFood('${food.id}')"
                                        class="text-red-600 hover:text-red-800 text-sm">Remove</button>
                            </td>
                        </tr>
                    `;
                });
            }
        });

        tbody.innerHTML = html || '<tr><td colspan="9" class="text-center text-gray-500 py-4">No foods added yet</td></tr>';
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

        fetch(`/diet-plans/${this.visitId}/copy-meal`, {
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
            this.showNotification('Failed to copy meal foods', 'error');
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

        fetch(`/diet-plans/${this.visitId}/complete`, {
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
                window.location.href = `/diet-plans/${result.diet_plan_id}`;
            } else {
                this.showNotification(result.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error completing diet plan:', error);
            this.showNotification('Failed to complete diet plan', 'error');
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

    escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }
}

// Make DietBuilder globally available
window.DietBuilder = DietBuilder;
