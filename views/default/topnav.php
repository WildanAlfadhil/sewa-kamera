<div class="topbar">
	<div class="navbar-left">
		<button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
			<i class="fa fa-bars"></i>
		</button>
		<h1 class="page-title"><?php echo $_SESSION['username'] ?? 'User'; ?> Dashboard</h1>
	</div>
	<div class="navbar-right">
		<button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
			<i class="fa fa-moon"></i>
		</button>
		<button class="notification-icon" aria-label="Notifications">
			<i class="fa fa-bell"></i>
			<span class="notification-badge">3</span>
		</button>
		<div class="user-dropdown">
			<img src="https://picsum.photos/seed/user123/40/40.jpg" alt="User Avatar" class="user-avatar">
		</div>
	</div>
</div>
