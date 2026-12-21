<!DOCTYPE html>
<html lang="en" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist Leads Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: { brand: '#F36B21', brand_hover: '#d85a16' }
                }
            }
        }
    </script>

    <style>
        body, div, table, tr, td, th, input, nav, a, span {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
        /* CRITICAL FIX: Prevents Tailwind Pagination arrows from being huge */
        nav[role="navigation"] svg {
            width: 20px;
            height: 20px;
        }
        nav[role="navigation"] span[aria-current="page"] span {
            background-color: #F36B21 !important;
            color: white !important;
            border-color: #F36B21 !important;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200 p-4 md:p-8 min-h-screen">

    <div class="max-w-7xl mx-auto">

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden ring-1 ring-gray-200 dark:ring-gray-700">

            <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex flex-col md:flex-row justify-between items-center gap-4 bg-white dark:bg-gray-800">

                <div class="flex items-center gap-3">
                    <div class="p-2 bg-orange-100 dark:bg-orange-900/30 rounded-lg text-brand">
                        <i class="bi bi-check-circle-fill text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">EOR Leads</h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Manage your download requests</p>
                    </div>
                    <span class="ml-2 px-3 py-1 text-xs font-semibold bg-gray-900 text-white dark:bg-gray-700 rounded-full">
                        {{ $leads->total() }} Total
                    </span>
                </div>

                <div class="flex items-center gap-3 w-full md:w-auto">

                    <div class="relative flex-grow md:flex-grow-0">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="searchInput" onkeyup="filterTable()"
                            class="w-full md:w-64 pl-10 pr-4 py-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-brand dark:text-white placeholder-gray-400"
                            placeholder="Search (current page)...">
                    </div>

                    <button onclick="exportTableToExcel()"
                        class="flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-medium transition-transform active:scale-95 shadow-md">
                        <i class="bi bi-file-earmark-excel"></i> <span class="hidden sm:inline">Export</span>
                    </button>

                    <button id="theme-toggle"
                        class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-yellow-400 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                        <i class="bi bi-moon-stars-fill dark:hidden"></i>
                        <i class="bi bi-sun-fill hidden dark:inline"></i>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="leadsTable">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            <th class="p-4 font-semibold">ID</th>
                            <th class="p-4 font-semibold">Name</th>
                            <th class="p-4 font-semibold">Contact Info</th>
                            <th class="p-4 font-semibold">Location (IP)</th>
                            <th class="p-4 font-semibold">Date Captured</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">

                                <td class="p-4 text-sm text-gray-400 font-mono">#{{ $lead->id }}</td>

                                <td class="p-4">
                                    <div class="font-semibold text-gray-800 dark:text-gray-100">{{ $lead->name }}</div>
                                </td>

                                <td class="p-4">
                                    <div class="flex flex-col">
                                        <a href="mailto:{{ $lead->email }}"
                                            class="text-sm text-brand hover:underline decoration-brand font-medium">{{ $lead->email }}</a>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $lead->phone }}</span>
                                    </div>
                                </td>

                                <td class="p-4">
                                    @if ($lead->ip_address)
                                        <a href="https://whatismyipaddress.com/ip/{{ $lead->ip_address }}" target="_blank"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-orange-50 dark:bg-orange-900/20 text-brand text-xs font-medium hover:bg-brand hover:text-white transition-colors">
                                            <i class="bi bi-geo-alt-fill"></i> {{ $lead->ip_address }}
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Unknown</span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    <div class="text-xs text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 inline-block px-2 py-1 rounded">
                                        {{ $lead->created_at->format('d M Y, h:i A') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-10 text-center text-gray-400 dark:text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <i class="bi bi-inbox text-4xl opacity-50"></i>
                                        <p>No leads found yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $leads->links('pagination::tailwind') }}
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 p-4 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} Occams Advisory Internal System
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script>
        // --- 1. Dark Mode Logic ---
        const toggleBtn = document.getElementById('theme-toggle');
        const htmlElement = document.documentElement;

        if (localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            htmlElement.classList.add('dark');
        } else {
            htmlElement.classList.remove('dark');
        }

        toggleBtn.addEventListener('click', () => {
            if (htmlElement.classList.contains('dark')) {
                htmlElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                htmlElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        });

        // --- 2. Filter Logic (Current Page Only) ---
        function filterTable() {
            var input = document.getElementById("searchInput").value.toUpperCase();
            var rows = document.getElementById("leadsTable").getElementsByTagName("tr");
            for (var i = 1; i < rows.length; i++) {
                var rowText = rows[i].textContent || rows[i].innerText;
                if (rowText.toUpperCase().indexOf(input) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }

        // --- 3. Excel Export Logic ---
        function exportTableToExcel() {
            var table = document.getElementById("leadsTable");
            var wb = XLSX.utils.table_to_book(table, { sheet: "Leads" });
            XLSX.writeFile(wb, "EOR_Leads_" + new Date().toISOString().slice(0, 10) + ".xlsx");
        }
    </script>
</body>
</html>
