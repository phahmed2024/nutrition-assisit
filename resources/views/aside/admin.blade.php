   {{-- admin aside --}}
   <aside  id="main-sidebar"  class="hidden absolute top-18 border rounded-lg left-0 w-64 bg-white shadow-md z-[100] dark:bg-gray-800">
       <div class="p-4 border-b">
           <h1 class="text-xl font-bold text-gray-800 flex items-center">
               <i class="fas fa-chart-line mr-2 text-blue-500"></i>
               Admin Panel
           </h1>
       </div>
       <div class="px-2">
           <ul class="space-y-2">
               <li>
                   <a href="{{ route('dashboard.index') }}"
                       class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                       <i class="fas fa-home text-gray-500 w-5"></i>
                       <span class="ml-3">Dashboard</span>
                   </a>
               </li>
               <li>
                   <a href="{{ route('subscriptionpackages.index') }}"
                       class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                       <i class="fas fa-users text-gray-500 w-5"></i>
                       <span class="ml-3">Packages</span>
                   </a>
               </li>
               <li>
                        <a href="{{ route('subscriptions.index') }}"
                            class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                            <i class="fas fa-shopping-cart text-gray-500 w-5"></i>
                            <span class="ml-3">Subscriptions</span>
                        </a>
                    </li>
               <li>
                   <a href="{{  route('servingPresets.edit') }}"
                       class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                       <i class="fa-solid fa-shuffle" style="color: #616161;"></i>

                       <span class="ml-3">Edit Serving Preset</span>
                    </a>
               </li>
                <li>
                   <a href="{{  route('exchangeListItems.index') }}"
                       class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                       <i class="fa-solid fa-shuffle" style="color: #616161;"></i>

                       <span class="ml-3">Exchange List Items</span>
                    </a>
               </li>

                <li>
                   <a href="{{  route('foods.index') }}"
                       class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                       <i class="fa-solid fa-shuffle" style="color: #616161;"></i>

                       <span class="ml-3">Foods</span>
                    </a>
               </li>

                 <li>
                   {{-- <a href="{{  url('/allInactive') }}"
                       class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                     <i class="fa-brands fa-napster" style="color: #616161;"></i>

                       <span class="ml-3">Past Reserv.</span>
                    </a> --}}
               </li>
               <li>
                   <a href="{{ route('settings.index') }}"
                       class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group">
                       <i class="fas fa-cog text-gray-500 w-5"></i>
                       <span class="ml-3">Settings</span>
                   </a>
               </li>


           </ul>
       </div>
   </aside>
