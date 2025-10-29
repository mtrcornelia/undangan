 <div id="pelanggan-section" class="section hidden">
     <div class="mb-6">
         <div class="flex justify-between items-center">
             <div>
                 <h2 class="text-xl font-bold text-gray-800">Kelola Pelanggan</h2>
                 <p class="text-gray-600">Daftar dan informasi pelanggan</p>
             </div>
             <div class="flex gap-3">
                 <input type="text" placeholder="Cari pelanggan..."
                     class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink">
                 <button
                     class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-6 py-2 rounded-lg font-semibold hover:shadow-lg transition-all">
                     + Tambah Pelanggan
                 </button>
             </div>
         </div>
     </div>

     <div class="bg-white rounded-xl shadow-sm border border-gray-100">
         <div class="overflow-x-auto">
             <table class="w-full">
                 <thead class="bg-gray-50">
                     <tr>
                         <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                             Pelanggan</th>
                         <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                             Email</th>
                         <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                             Undangan</th>
                         <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                             Status</th>
                         <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                             Aksi</th>
                     </tr>
                 </thead>
                 <tbody class="bg-white divide-y divide-gray-200">
                     <tr class="hover:bg-gray-50">
                         <td class="px-6 py-4 whitespace-nowrap">
                             <div class="flex items-center">
                                 <div class="w-10 h-10 bg-soft-pink rounded-full flex items-center justify-center">
                                     <span class="text-white font-bold">S</span>
                                 </div>
                                 <div class="ml-4">
                                     <div class="text-sm font-medium text-gray-900">Sarah Wijaya</div>
                                     <div class="text-sm text-gray-500">+62 812-1111-2222</div>
                                 </div>
                             </div>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">sarah@email.com
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">3 undangan</td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             <span
                                 class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                             <button class="text-soft-pink hover:text-soft-purple mr-3">Detail</button>
                             <button class="text-gray-600 hover:text-gray-900">Edit</button>
                         </td>
                     </tr>
                     <tr class="hover:bg-gray-50">
                         <td class="px-6 py-4 whitespace-nowrap">
                             <div class="flex items-center">
                                 <div class="w-10 h-10 bg-soft-blue rounded-full flex items-center justify-center">
                                     <span class="text-white font-bold">A</span>
                                 </div>
                                 <div class="ml-4">
                                     <div class="text-sm font-medium text-gray-900">Ahmad Rizki</div>
                                     <div class="text-sm text-gray-500">+62 813-3333-4444</div>
                                 </div>
                             </div>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">ahmad@email.com
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">1 undangan</td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             <span
                                 class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                             <button class="text-soft-pink hover:text-soft-purple mr-3">Detail</button>
                             <button class="text-gray-600 hover:text-gray-900">Edit</button>
                         </td>
                     </tr>
                     <tr class="hover:bg-gray-50">
                         <td class="px-6 py-4 whitespace-nowrap">
                             <div class="flex items-center">
                                 <div class="w-10 h-10 bg-soft-purple rounded-full flex items-center justify-center">
                                     <span class="text-white font-bold">D</span>
                                 </div>
                                 <div class="ml-4">
                                     <div class="text-sm font-medium text-gray-900">Dina Sari</div>
                                     <div class="text-sm text-gray-500">+62 814-5555-6666</div>
                                 </div>
                             </div>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">dina@email.com
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2 undangan</td>
                         <td class="px-6 py-4 whitespace-nowrap">
                             <span
                                 class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                         </td>
                         <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                             <button class="text-soft-pink hover:text-soft-purple mr-3">Detail</button>
                             <button class="text-gray-600 hover:text-gray-900">Edit</button>
                         </td>
                     </tr>
                 </tbody>
             </table>
         </div>
     </div>
 </div>
