<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Scheme Deadlines</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #search-schemes:focus {
            outline: 2px solid #16a34a; /* Tailwind green-700 */
            outline-offset: 2px;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.3); /* Lighter green shadow */
        }
        #category-filter:focus {
            outline: 2px solid #16a34a; /* Tailwind green-700 */
            outline-offset: 2px;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.3); /* Lighter green shadow */
        }

    </style>
    <script>
        function toggleDetails(rowId) {
            const detailsRow = document.getElementById(`details-${rowId}`);
            detailsRow.classList.toggle('hidden');
        }

        function filterSchemes() {
            const searchInput = document.getElementById('search-schemes').value.toLowerCase();
            const categoryFilter = document.getElementById('category-filter').value.toLowerCase();
            const schemeRows = document.querySelectorAll('tbody tr:not([id^="details"])');

            schemeRows.forEach(row => {
                const schemeName = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
                const category = row.querySelector('td:nth-child(2) span').textContent.toLowerCase();

                const nameMatch = schemeName.includes(searchInput);
                const categoryMatch = categoryFilter === '' || category === categoryFilter;

                if (nameMatch && categoryMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Also hide any open details rows
            document.querySelectorAll('tr[id^="details"].bg-gray-50').forEach(detailRow => {
                detailRow.style.display = 'none';
            });
        }
    </script>
</head>
<body class="bg-gray-100 ">
<header class="sticky w-full top-0">
    <nav>
        <div class="grid grid-cols-2 bg-green-700 p-4">
            <div class="text-2xl text-white"><h1><span>🌿</span>Agri-Trek</h1></div>
            <div class="flex justify-end space-x-8">
                <a href="dashboard.php" class="text-xl text-white hover:text-gray-300">Home</a>
            </div>
        </div>
    </nav>
</header>
    <div class="p-8">
        <div class="container mx-auto bg-white shadow-md rounded-md overflow-hidden">
            <div class="bg-green-600 text-white py-4 px-6">
                <h2 class="text-xl font-semibold">Upcoming Agricultural Scheme Deadlines</h2>
            </div>
            <div class="px-6 py-4 flex space-x-4">
                <input
                    type="text"
                    id="search-schemes"
                    placeholder="Search schemes..."
                    class="w-64 border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    oninput="filterSchemes()"
                />
                <select
                    id="category-filter"
                    class="border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500"
                    onchange="filterSchemes()"
                >
                    <option value="">All Categories</option>
                    <option value="financial support">Financial Support</option>
                    <option value="food security">Food Security</option>
                    <option value="irrigation">Irrigation</option>
                    <option value="insurance">Insurance</option>
                    <option value="soil management">Soil Management</option>
                    <option value="market access">Market Access</option>
                    <option value="credit">Credit</option>
                    <option value="agri development">Agri Development</option>
                    <option value="organic farming">Organic Farming</option>
                    <option value="pension">Pension</option>
                    <option value="fisheries">Fisheries</option>
                    <option value="animal husbandry">Animal Husbandry</option>
                    <option value="oilseeds">Oilseeds</option>
                    <option value="agroforestry">Agroforestry</option>
                    <option value="horticulture">Horticulture</option>
                    <option value="livestock">Livestock</option>
                    <option value="food processing">Food Processing</option>
                    <option value="sugar industry">Sugar Industry</option>
                    <option value="beekeeping">Beekeeping</option>
                </select>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Scheme Name
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Category
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            End Date
                        </th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Action</span>
                        </th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Details</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr id="row-1">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            PM Kisan Samman Nidhi
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-green-200 text-green-800 text-xs font-medium rounded-full px-2.5 py-0.5">
                                Financial Support
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            31 Mar 2025
                        </td>
                        <td>
                            <a href="https://pmkisan.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a>
                        </td>
                        <td>
                            <button onclick="toggleDetails(1)" class="p-2 bg-green-700 text-white rounded-md">Details</button>
                        </td>
                    </tr>
                    <tr id="details-1" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Provides income support to all landholding farmer families in the country.</div>
                                <div><strong>Start Date:</strong> 01 Dec 2018</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Helps farmers to meet their financial needs for procuring various inputs related to agriculture and allied activities as well as domestic needs.</div>
                            </div>
                        </td>
                    </tr>
                    <tr id="row-2">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            National Food Security Mission
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-yellow-200 text-yellow-800 text-xs font-medium rounded-full px-2.5 py-0.5">
                                Food Security
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            31 Mar 2025
                        </td>
                        <td>
                            <a href="https://www.nfsm.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a>
                        </td>
                        <td>
                            <button onclick="toggleDetails(2)" class="p-2 bg-green-700 text-white rounded-md">Details</button>
                        </td>
                    </tr>
                    <tr id="details-2" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> To increase production of rice, wheat, pulses, coarse cereals and nutri-cereals through area expansion and productivity enhancement.</div>
                                <div><strong>Start Date:</strong> 2007-08</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Enhances food grain production and productivity, restores soil fertility and productivity at the individual farm level, and enhances farm income.</div>
                            </div>
                        </td>
                    </tr>
                    <tr id="row-3">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Micro Irrigation Fund
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-blue-200 text-blue-800 text-xs font-medium rounded-full px-2.5 py-0.5">
                                Irrigation
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            30 Apr 2025
                        </td>
                        <td>
                            <a href="https://www.nabard.org/content1.aspx?id=1720&catid=8&mid=8" class="p-2 bg-green-700 text-white rounded-md">Register</a>
                        </td>
                        <td>
                            <button onclick="toggleDetails(3)" class="p-2 bg-green-700 text-white rounded-md">Details</button>
                        </td>
                    </tr>
                    <tr id="details-3" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> To facilitate the expansion of micro irrigation coverage by providing states with access to funds.</div>
                                <div><strong>Start Date:</strong> 2018-19</div>
                                <div><strong>End Date:</strong> 30 Apr 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Encourages water-use efficiency, enhances crop productivity and farmers' income.</div>
                            </div>
                        </td>
                    </tr>
                    <tr id="row-4">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Pradhan Mantri Fasal Bima Yojana
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-indigo-200 text-indigo-800 text-xs font-medium rounded-full px-2.5 py-0.5">
                                Insurance
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            31 May 2025
                        </td>
                        <td>
                            <a href="https://pmfby.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a>
                        </td>
                        <td>
                            <button onclick="toggleDetails(4)" class="p-2 bg-green-700 text-white rounded-md">Details</button>
                        </td>
                    </tr>
                    <tr id="details-4" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Provides a comprehensive risk solution at the lowest uniform premium across the country for all farmers growing food & non-food crops.</div>
                                <div><strong>Start Date:</strong> Rabi 2016</div>
                                <div><strong>End Date:</strong> 31 May 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Protects farmers against crop loss due to natural calamities, pests & diseases. Ensures income stability and encourages farmers to adopt innovative and modern agricultural practices.</div>
                            </div>
                        </td>
                    </tr>
                    <tr id="row-5">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Soil Health Card Scheme
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-teal-200 text-teal-800 text-xs font-medium rounded-full px-2.5 py-0.5">
                                Soil Management
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            30 Jun 2025
                        </td>
                        <td>
                            <a href="https://soilhealth.dac.gov.in/home" class="p-2 bg-green-700 text-white rounded-md">Register</a>
                        </td>
                        <td>
                            <button onclick="toggleDetails(5)" class="p-2 bg-green-700 text-white rounded-md">Details</button>
                        </td>
                    </tr>
                    <tr id="details-5" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> To issue soil health cards to farmers every two years so as to provide a basis to address nutrient deficiencies in fertilization practices.</div>
                                <div><strong>Start Date:</strong> 19 Feb 2015</div>
                                <div><strong>End Date:</strong> 30 Jun 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Helps farmers to improve soil health and fertility by providing recommendations on the required nutrients and fertilizers, leading to increased productivity and reduced cost of cultivation.</div>
                            </div>
                        </td>
                    </tr>
                    <tr id="row-6">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">eNAM (National Agriculture Market)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-pink-200 text-pink-800 text-xs font-medium rounded-full px-2.5 py-0.5">Market Access</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Dec 2025</td>
                        <td><a href="https://enam.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(6)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-6" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Integrates APMC markets across India for transparent price discovery.</div>
                                <div><strong>Start Date:</strong> Apr 2016</div>
                                <div><strong>End Date:</strong> 31 Dec 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Better price realization and access to a national market.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-7">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Kisan Credit Card (KCC)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-purple-200 text-purple-800 text-xs font-medium rounded-full px-2.5 py-0.5">Credit</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2026</td>
                        <td><a href="https://www.pmkisan.gov.in/KisanCreditCard.aspx" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(7)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-7" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Provides timely access to credit for farmers to meet their production needs.</div>
                                <div><strong>Start Date:</strong> 1998</div>
                                <div><strong>End Date:</strong> 31 Mar 2026</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Simplified access to loans and interest subvention benefits.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-8">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">PM Krishi Sinchai Yojana</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-cyan-200 text-cyan-800 text-xs font-medium rounded-full px-2.5 py-0.5">Irrigation</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Dec 2025</td>
                        <td><a href="https://pmksy.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(8)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-8" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Aims to ensure access to irrigation for every farm.</div>
                                <div><strong>Start Date:</strong> Jul 2015</div>
                                <div><strong>End Date:</strong> 31 Dec 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Improves water use efficiency and agricultural productivity.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-9">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Rashtriya Krishi Vikas Yojana (RKVY)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-orange-200 text-orange-800 text-xs font-medium rounded-full px-2.5 py-0.5">Agri Development</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2026</td>
                        <td><a href="https://rkvy.nic.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        
                        <td><button onclick="toggleDetails(9)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-9" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Promotes holistic development of agriculture and allied sectors.</div>
                                <div><strong>Start Date:</strong> 2007</div>
                                <div><strong>End Date:</strong> 31 Mar 2026</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Funds infrastructure, innovation, and productivity initiatives.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-10">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Paramparagat Krishi Vikas Yojana</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-lime-200 text-lime-800 text-xs font-medium rounded-full px-2.5 py-0.5">Organic Farming</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">30 Sep 2025</td>
                        <td><a href="https://pgsindia-ncof.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(10)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-10" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Encourages farmers to adopt traditional organic farming techniques.</div>
                                <div><strong>Start Date:</strong> 2015</div>
                                <div><strong>End Date:</strong> 30 Sep 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Promotes sustainable and chemical-free farming.</div>
                            </div>
                        </td>
                    </tr>
                    
                    <tr id="row-11">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Pradhan Mantri Kisan Maan-Dhan Yojana</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-rose-200 text-rose-800 text-xs font-medium rounded-full px-2.5 py-0.5">Pension</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2027</td>
                        <td><a href="https://maandhan.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(11)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-11" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> A pension scheme for small and marginal farmers.</div>
                                <div><strong>Start Date:</strong> 2019</div>
                                <div><strong>End Date:</strong> 31 Mar 2027</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Provides a monthly pension of ₹3000 to eligible farmers upon reaching 60 years of age.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-12">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Pradhan Mantri Matsya Sampada Yojana</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-indigo-200 text-indigo-800 text-xs font-medium rounded-full px-2.5 py-0.5">Fisheries</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2025</td>
                        <td><a href="https://dof.gov.in/pmmsy" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(12)" class="p-2 bg-green-700 text-white rounded-md">Details</button>
                        </td>
                    </tr>
                    <tr id="details-12" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> A scheme to develop the fisheries sector.</div>
                                <div><strong>Start Date:</strong> 2020</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Enhances fish production and productivity, infrastructure development, and welfare of fishermen.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-13">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Animal Husbandry Infrastructure Development Fund</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-amber-200 text-amber-800 text-xs font-medium rounded-full px-2.5 py-0.5">Animal Husbandry</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2025</td>
                        <td><a href="https://ahidf.udyamimitra.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(13)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-13" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Supports investments in animal husbandry infrastructure.</div>
                                <div><strong>Start Date:</strong> 2020</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Incentivizes private investment in dairy processing, meat processing, and animal feed plants.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-14">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">National Mission on Oilseeds and Oil Palm</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-yellow-200 text-yellow-800 text-xs font-medium rounded-full px-2.5 py-0.5">Oilseeds</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2026</td>
                        <td><a href="https://nmop.dac.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(14)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-14" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Aims to increase the production of oilseeds and oil palm in India.</div>
                                <div><strong>Start Date:</strong> 2018</div>
                                <div><strong>End Date:</strong> 31 Mar 2026</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Increases area under cultivation, improves productivity, and reduces dependence on imports.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-15">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Sub-Mission on Agroforestry (SMAF)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-emerald-200 text-emerald-800 text-xs font-medium rounded-full px-2.5 py-0.5">Agroforestry</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2025</td>
                        <td><a href="https://smaf.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(15)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-15" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Promotes tree planting along with crops for ecological balance.</div>
                                <div><strong>Start Date:</strong> 2016-17</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Increases farm income, provides raw material for wood-based industries, and helps in climate change mitigation.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-16">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Mission for Integrated Development of Horticulture (MIDH)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-pink-200 text-pink-800 text-xs font-medium rounded-full px-2.5 py-0.5">Horticulture</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2026</td>
                        <td><a href="https://midh.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(16)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-16" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Promotes holistic growth of the horticulture sector.</div>
                                <div><strong>Start Date:</strong> 2014</div>
                                <div><strong>End Date:</strong> 31 Mar 2026</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Increases production and productivity of fruits, vegetables, and other horticulture crops.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-17">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">National Livestock Mission (NLM)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-rose-200 text-rose-800 text-xs font-medium rounded-full px-2.5 py-0.5">Livestock</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2025</td>
                        <td><a href="https://nlm.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(17)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-17" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Aims at sustainable development of the livestock sector.</div>
                                <div><strong>Start Date:</strong> 2014-15</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Increases production and productivity of livestock, and promotes entrepreneurship in the sector.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-18">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Pradhan Mantri Kisan Sampada Yojana</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-green-200 text-green-800 text-xs font-medium rounded-full px-2.5 py-0.5">Food Processing</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2026</td>
                        <td><a href="https://mofpi.gov.in/pmksy" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(18)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-18" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> A scheme to create modern infrastructure for food processing.</div>
                                <div><strong>Start Date:</strong> 2017</div>
                                <div><strong>End Date:</strong> 31 Mar 2026</div>
                                <div><strong>Benefits:</strong> Helps in reducing food wastage, increasing processing levels, and enhancing farmers' income.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-19">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Sugar Technology Development Fund</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-indigo-200 text-indigo-800 text-xs font-medium rounded-full px-2.5 py-0.5">Sugar Industry</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2025</td>
                        <td><a href="https://dfpd.gov.in/sugar-technology-development-fund.htm" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(19)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-19" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                 <div><strong>Description:</strong> Promotes research and development in the sugar industry.</div>
                                <div><strong>Start Date:</strong> N/A</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div class="md:col-span-3"><strong>Benefits:</strong> Encourages adoption of new technologies for improved efficiency and sugar recovery.</div>
                            </div>
                        </td>
                    </tr>

                    <tr id="row-20">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">National Beekeeping and Honey Mission</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="inline-flex items-center bg-yellow-200 text-yellow-800 text-xs font-medium rounded-full px-2.5 py-0.5">Beekeeping</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">31 Mar 2025</td>
                        <td><a href="https://nbhm.gov.in/" class="p-2 bg-green-700 text-white rounded-md">Register</a></td>
                        <td><button onclick="toggleDetails(20)" class="p-2 bg-green-700 text-white rounded-md">Details</button></td>
                    </tr>
                    <tr id="details-20" class="hidden bg-gray-50">
                        <td colspan="5" class="px-6 py-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div><strong>Description:</strong> Promotes holistic development of the beekeeping industry.</div>
                                <div><strong>Start Date:</strong> 2020</div>
                                <div><strong>End Date:</strong> 31 Mar 2025</div>
                                <div><strong>Benefits:</strong> Increases honey production, improves quality, and enhances income of beekeepers.</div>
                            </div>
                        </td>
                    </tr>
                    
                </tbody>
            </table>
        </div>
    </div>
    <footer class="bg-black text-white mt-10">
        <div class="grid grid-cols-1 md:grid-cols-3 p-4 gap-5">
            <div>
                <h1 class="text-xl">Agri-Trek</h1>
                <p>Agricultural Management System for computerizing farmer details, land information, and beneficiary schemes.</p>
            </div>

            <div>
                <h1>Quick Links</h1>
                <ul>
                    <li><a href="#home" class="hover:underline">Home</a></li>
                    <li><a href="farmermanagement.php" class="hover:underline">Farmers</a></li>
                    <li><a href="land_registration.php" class="hover:underline">Land details</a></li>
                    <li><a href="schemes.php" class="hover:underline">Schemes</a></li>
                    <li><a href="#contact" class="hover:underline">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h1>Contact</h1>
                <ul>
                    <li>📍 123 Agri Avenue, Bengaluru, Karnataka, 560001, India</li>
                    <li>📞 +91 123 456 7890</li>
                    <li>📧 info@agritrek.com</li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
