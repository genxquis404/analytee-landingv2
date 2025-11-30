<?php
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) === 0;
    }
}

$currentView = $currentView ?? 'dashboard.overview';

$isDashboard    = str_starts_with($currentView, 'dashboard.');
$isBlog         = str_starts_with($currentView, 'blog.');
$isFaq          = str_starts_with($currentView, 'faq.');
$isApi          = str_starts_with($currentView, 'api.');
$isOrmCx        = str_starts_with($currentView, 'ormcx.');

$isBlogList        = $currentView === 'blog.list';
$isBlogCreate      = $currentView === 'blog.create';
$isBlogCategories  = $currentView === 'blog.categories';
$isBlogTags        = $currentView === 'blog.tags';

$isFaqList   = $currentView === 'faq.list';
$isFaqCreate = $currentView === 'faq.create';

$isOrmDashboard = $currentView === 'ormcx.dashboard';
$isOrmConfig    = $currentView === 'ormcx.config';
$isOrmPrompt    = $currentView === 'ormcx.prompt';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.plot.ly/plotly-3.1.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2563eb',
                        secondary: '#1e293b',
                        accent: '#3b82f6',
                        success: '#10b981',
                        warning: '#f59e0b',
                        danger: '#ef4444',
                        dark: '#0f172a',
                        surface: '#ffffff',
                        background: '#F7F9FC',
                        light: '#FFFFFF',
                        'light-gray': '#F8FAFC',
                        'border-light': '#E2E8F0',
                        'text-dark': '#1A1A1A',
                        'text-medium': '#2C2C2C',
                        'text-light': '#64748B'
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #CBD5E1; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
        .submenu-collapsed { display: none; }
        .submenu-expanded { display: block; }
    </style>
</head>
<body class="bg-background text-text-dark font-sans antialiased overflow-hidden">

<div id="app-container" class="flex h-screen w-full">

    <!-- Sidebar -->
    <aside id="sidebar" class="w-72 bg-light text-text-medium flex flex-col border-r border-border-light shadow-sm flex-shrink-0 transition-all duration-300">
        <!-- Logo Section -->
        <div class="h-16 flex items-center px-6 border-b border-border-light bg-light z-10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 flex items-center justify-center bg-primary rounded-lg text-white font-bold text-xl">
                    <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                </div>
                <span class="text-text-dark font-bold text-lg tracking-tight">AdminPanel</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll py-4 px-3 space-y-1">

            <!-- Main -->
            <a href="/dashboard/index.php?view=dashboard.overview"
               class="<?php echo $isDashboard
                   ? 'flex items-center gap-3 px-3 py-2.5 text-white bg-primary rounded-lg shadow-sm group transition-all'
                   : 'flex items-center gap-3 px-3 py-2.5 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group'; ?>">
                <i class="fa-solid fa-gauge w-5 text-center<?php echo $isDashboard ? '' : ' text-text-light group-hover:text-text-dark transition-colors'; ?>"></i>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <!-- Content & Support -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-text-light uppercase tracking-wider">Content & Support</div>

            <!-- Blogs -->
            <div class="blog-menu-group">
                <button onclick="toggleSubmenu('blog-submenu', this)"
                        class="w-full flex items-center justify-between px-3 py-2 <?php echo $isBlog ? 'bg-primary text-white' : 'hover:bg-light-gray hover:text-text-dark'; ?> rounded-lg transition-colors group">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-blog w-5 text-center<?php echo $isBlog ? '' : ' text-text-light group-hover:text-text-dark transition-colors'; ?>"></i>
                        <span class="text-sm">Blogs</span>
                    </div>
                    <i class="fa-solid fa-chevron-<?php echo ($isBlog || $isBlogList || $isBlogCreate || $isBlogCategories || $isBlogTags) ? 'down' : 'right'; ?> text-xs submenu-chevron transition-transform"></i>
                </button>
                
                <!-- Blog subitems -->
                <div id="blog-submenu" class="pl-8 pr-2 space-y-1 text-xs text-text-light <?php echo ($isBlog || $isBlogList || $isBlogCreate || $isBlogCategories || $isBlogTags) ? 'submenu-expanded' : 'submenu-collapsed'; ?>">
                    <a href="/dashboard/index.php?view=blog.list"
                       class="block py-1.5 rounded <?php echo $isBlogList ? 'bg-light-gray text-text-dark font-medium' : 'hover:bg-light-gray hover:text-text-dark'; ?>">
                        View All Posts
                    </a>
                    <a href="/dashboard/index.php?view=blog.create"
                       class="block py-1.5 rounded <?php echo $isBlogCreate ? 'bg-light-gray text-text-dark font-medium' : 'hover:bg-light-gray hover:text-text-dark'; ?>">
                        Add New
                    </a>
                    <a href="/dashboard/index.php?view=blog.categories"
                       class="block py-1.5 rounded <?php echo $isBlogCategories ? 'bg-light-gray text-text-dark font-medium' : 'hover:bg-light-gray hover:text-text-dark'; ?>">
                        Manage Categories
                    </a>
                    <a href="/dashboard/index.php?view=blog.tags"
                       class="block py-1.5 rounded <?php echo $isBlogTags ? 'bg-light-gray text-text-dark font-medium' : 'hover:bg-light-gray hover:text-text-dark'; ?>">
                        Manage Tags
                    </a>
                </div>
            </div>

            <!-- FAQs -->
            <div class="faq-menu-group">
                <button onclick="toggleSubmenu('faq-submenu', this)"
                        class="w-full flex items-center justify-between px-3 py-2 <?php echo $isFaq ? 'bg-primary text-white' : 'hover:bg-light-gray hover:text-text-dark'; ?> rounded-lg transition-colors group">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-question w-5 text-center<?php echo $isFaq ? '' : ' text-text-light group-hover:text-text-dark transition-colors'; ?>"></i>
                        <span class="text-sm">FAQs</span>
                    </div>
                    <i class="fa-solid fa-chevron-<?php echo ($isFaq || $isFaqList || $isFaqCreate) ? 'down' : 'right'; ?> text-xs submenu-chevron transition-transform"></i>
                </button>
                
                <!-- FAQ subitems -->
                <div id="faq-submenu" class="pl-8 pr-2 space-y-1 text-xs text-text-light <?php echo ($isFaq || $isFaqList || $isFaqCreate) ? 'submenu-expanded' : 'submenu-collapsed'; ?>">
                    <a href="/dashboard/index.php?view=faq.list"
                       class="block py-1.5 rounded <?php echo $isFaqList ? 'bg-light-gray text-text-dark font-medium' : 'hover:bg-light-gray hover:text-text-dark'; ?>">
                        Todas las FAQs
                    </a>
                    <a href="/dashboard/index.php?view=faq.create"
                       class="block py-1.5 rounded <?php echo $isFaqCreate ? 'bg-light-gray text-text-dark font-medium' : 'hover:bg-light-gray hover:text-text-dark'; ?>">
                        Nueva FAQ
                    </a>
                </div>
            </div>

            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-headset w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Support</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-envelope w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Mail System</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-bell w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Manual Notifications</span>
            </a>

            <!-- AI System -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-text-light uppercase tracking-wider">AI System</div>

            <!-- ORM+CX -->
            <a href="/dashboard/index.php?view=ormcx.dashboard"
               class="<?php echo $isOrmDashboard
                   ? 'flex items-center gap-3 px-3 py-2.5 bg-primary text-white rounded-lg shadow-sm transition-colors group'
                   : 'flex items-center gap-3 px-3 py-2.5 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group'; ?>">
                <i class="fa-solid fa-chart-line w-5 text-center<?php echo $isOrmDashboard ? '' : ' text-text-light group-hover:text-text-dark transition-colors'; ?>"></i>
                <span class="text-sm">ORM+CX Dashboard</span>
            </a>
            <a href="/dashboard/index.php?view=ormcx.config"
               class="<?php echo $isOrmConfig
                   ? 'flex items-center gap-3 px-3 py-2 bg-primary text-white rounded-lg shadow-sm transition-colors group'
                   : 'flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group'; ?>">
                <i class="fa-solid fa-gear w-5 text-center<?php echo $isOrmConfig ? '' : ' text-text-light group-hover:text-text-dark transition-colors'; ?>"></i>
                <span class="text-sm">ORM+CX Config</span>
            </a>
            <a href="/dashboard/index.php?view=ormcx.prompt"
               class="<?php echo $isOrmPrompt
                   ? 'flex items-center gap-3 px-3 py-2 bg-primary text-white rounded-lg shadow-sm transition-colors group'
                   : 'flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group'; ?>">
                <i class="fa-solid fa-wand-magic-sparkles w-5 text-center<?php echo $isOrmPrompt ? '' : ' text-text-light group-hover:text-text-dark transition-colors'; ?>"></i>
                <span class="text-sm">ORM+CX Prompt</span>
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-server w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Proxies</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-robot w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">AI Settings</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-chart-pie w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">AI Report</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">AI Templates</span>
            </a>

            <!-- Finance -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-text-light uppercase tracking-wider">Finance</div>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-box-open w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Plans</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-coins w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Credit Rates</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-ticket w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Coupons</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-handshake w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Affiliate</span>
            </a>
            <div class="payments-menu-group">
                <button onclick="toggleSubmenu('payments-submenu', this)"
                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-money-bill-wave w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                        <span class="text-sm">Payments</span>
                    </div>
                    <i class="fa-solid fa-chevron-right text-xs submenu-chevron transition-transform"></i>
                </button>
                <!-- Payments submenu -->
                <div id="payments-submenu" class="pl-10 pr-2 space-y-1 mt-1 text-xs text-text-light submenu-collapsed">
                    <a href="#" class="block py-1.5 rounded hover:bg-light-gray hover:text-text-dark">Payment Report</a>
                    <a href="#" class="block py-1.5 rounded hover:bg-light-gray hover:text-text-dark">History</a>
                    <a href="#" class="block py-1.5 rounded hover:bg-light-gray hover:text-text-dark">Subscriptions</a>
                </div>
            </div>

            <!-- Users -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-text-light uppercase tracking-wider">User Portal</div>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-users w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Users</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-file-user w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">User Report</span>
            </a>

            <!-- System -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-text-light uppercase tracking-wider">System</div>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-palette w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Themes</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-gear w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Settings</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-store w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Marketplace</span>
            </a>
            <a href="/dashboard/index.php?view=api.settings"
               class="<?php echo $isApi
                   ? 'flex items-center gap-3 px-3 py-2 bg-primary text-white rounded-lg shadow-sm transition-colors group'
                   : 'flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group'; ?>">
                <i class="fa-solid fa-key w-5 text-center<?php echo $isApi ? '' : ' text-text-light group-hover:text-text-dark transition-colors'; ?>"></i>
                <span class="text-sm">Credenciales & APIs</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-code w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">API Integration</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group">
                <i class="fa-solid fa-language w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Languages</span>
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 hover:bg-light-gray hover:text-text-dark rounded-lg transition-colors group mb-20">
                <i class="fa-solid fa-clock w-5 text-center text-text-light group-hover:text-text-dark transition-colors"></i>
                <span class="text-sm">Crons</span>
            </a>
        </nav>

        <!-- User Plan Status (Footer) -->
        <div class="p-4 bg-light-gray border-t border-border-light">
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs font-semibold text-text-light uppercase">Your Plan</span>
                <span class="px-2 py-0.5 bg-success/20 text-success text-[10px] font-bold rounded-full uppercase">Active</span>
            </div>
            <h4 class="text-text-dark font-bold text-sm mb-1">Started Plan</h4>
            <p class="text-xs text-text-light mb-3">Expire: Unlimited</p>

            <div class="flex justify-between text-xs text-text-medium mb-1">
                <span>Credits used</span>
                <span>84 / 100k</span>
            </div>
            <div class="w-full bg-border-light rounded-full h-1.5">
                <div class="bg-gradient-to-r from-blue-500 to-cyan-400 h-1.5 rounded-full" style="width: 8%"></div>
            </div>
        </div>
    </aside>

    <!-- Main Content Shell -->
    <div id="main-shell" class="flex-1 flex flex-col overflow-hidden relative bg-light">

        <!-- Top Header -->
        <header id="header" class="h-16 bg-light border-b border-border-light flex items-center justify-between px-6 z-10 shadow-sm">
            <!-- Left: Search & Breadcrumb -->
            <div class="flex items-center gap-4">
                <button class="text-text-light hover:text-text-dark lg:hidden">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div class="relative hidden md:block">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-text-light text-sm"></i>
                    <input type="text" placeholder="Search..." class="pl-9 pr-4 py-2 bg-light-gray border-none rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:bg-light transition-all w-64 text-text-dark placeholder-text-light outline-none">
                </div>
            </div>

            <!-- Right: Actions & Profile -->
            <div class="flex items-center gap-4">
                <button class="w-9 h-9 rounded-full flex items-center justify-center text-text-light hover:bg-light-gray transition-colors relative">
                    <i class="fa-regular fa-bell"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-danger rounded-full border-2 border-light"></span>
                </button>
                <button class="w-9 h-9 rounded-full flex items-center justify-center text-text-light hover:bg-light-gray transition-colors">
                    <i class="fa-solid fa-sun"></i>
                </button>
                <div class="h-8 w-px bg-border-light mx-1"></div>
                <div class="flex items-center gap-3 cursor-pointer p-1 hover:bg-light-gray rounded-lg transition-colors">
                    <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-3.jpg" alt="Admin" class="w-9 h-9 rounded-full object-cover border border-border-light">
                    <div class="hidden md:block text-left">
                        <p class="text-sm font-semibold text-text-dark leading-tight"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Alex Morgan'); ?></p>
                        <p class="text-xs text-text-light">Super Admin</p>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs text-text-light"></i>
                </div>
                <form method="post" action="logout.php" class="inline">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Logout</button>
                </form>
            </div>
        </header>

        <!-- Dynamic Inner View Container -->
        <main id="content-area" class="flex-1 flex flex-col overflow-hidden relative bg-light">
            <?php
            if (isset($inner_view) && is_string($inner_view) && file_exists($inner_view)) {
                include $inner_view;
            } else {
                ?>
                <div class="flex-1 overflow-y-auto p-6">
                    <div class="max-w-3xl mx-auto">
                        <div class="bg-light border border-dashed border-border-light rounded-2xl p-10 text-center">
                            <div class="mb-4">
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-amber-100 text-amber-600">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </span>
                            </div>
                            <h1 class="text-xl font-semibold text-text-dark mb-2">Vista no disponible</h1>
                            <p class="text-sm text-text-light">
                                No se ha podido cargar la vista solicitada. Vuelve al
                                <a href="/dashboard/index.php?view=dashboard.overview" class="text-primary hover:underline">dashboard principal</a>.
                            </p>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </main>
    </div>
</div>

<script>
    // Mobile sidebar toggle
    const sidebarToggle = document.querySelector('#header button:first-child');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebar.classList.add('-translate-x-full', 'lg:translate-x-0');
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    }

    // Submenu toggle functionality
    function toggleSubmenu(submenuId, buttonElement) {
        // Close all other submenus first
        const allSubmenus = document.querySelectorAll('[id$="-submenu"]');
        const allChevrons = document.querySelectorAll('.submenu-chevron');
        
        allSubmenus.forEach(submenu => {
            if (submenu.id !== submenuId) {
                submenu.classList.remove('submenu-expanded');
                submenu.classList.add('submenu-collapsed');
            }
        });
        
        allChevrons.forEach(chevron => {
            if (chevron !== buttonElement.querySelector('.submenu-chevron')) {
                chevron.classList.remove('fa-chevron-down');
                chevron.classList.add('fa-chevron-right');
            }
        });
        
        // Toggle current submenu
        const submenu = document.getElementById(submenuId);
        const chevron = buttonElement.querySelector('.submenu-chevron');
        
        if (submenu.classList.contains('submenu-collapsed')) {
            submenu.classList.remove('submenu-collapsed');
            submenu.classList.add('submenu-expanded');
            chevron.classList.remove('fa-chevron-right');
            chevron.classList.add('fa-chevron-down');
        } else {
            submenu.classList.remove('submenu-expanded');
            submenu.classList.add('submenu-collapsed');
            chevron.classList.remove('fa-chevron-down');
            chevron.classList.add('fa-chevron-right');
        }
    }

    // Initialize all submenus as collapsed on page load
    document.addEventListener('DOMContentLoaded', function() {
        const allSubmenus = document.querySelectorAll('[id$="-submenu"]');
        allSubmenus.forEach(submenu => {
            // Only collapse if not already expanded by PHP logic
            if (!submenu.classList.contains('submenu-expanded')) {
                submenu.classList.add('submenu-collapsed');
            }
        });
    });
</script>
</body>
</html>