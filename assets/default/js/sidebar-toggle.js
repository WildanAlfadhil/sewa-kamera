/**
 * Sidebar Toggle - Collapse/Expand sidebar functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const wrapper = document.querySelector('.wrapper');
    
    if (!sidebarToggle || !wrapper) return;
    
    // Load saved state from localStorage
    const isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (isSidebarCollapsed) {
        wrapper.classList.add('sidebar-collapsed');
    }
    
    // Toggle sidebar on button click
    sidebarToggle.addEventListener('click', function() {
        wrapper.classList.toggle('sidebar-collapsed');
        
        // Save state to localStorage
        const isCollapsed = wrapper.classList.contains('sidebar-collapsed');
        localStorage.setItem('sidebarCollapsed', isCollapsed);
    });
});
