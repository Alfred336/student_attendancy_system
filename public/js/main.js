// Custom JavaScript for Student Attendance Management System

document.addEventListener('DOMContentLoaded', () => {
    // Add active class to current sidebar link
    const currentPath = window.location.pathname;
    
    document.querySelectorAll('.sidebar-menu a').forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if (currentPath.includes(linkPath)) {
            // Remove active class from all
            document.querySelectorAll('.sidebar-menu a').forEach(l => l.classList.remove('active'));
            // Add active class to matched link
            link.classList.add('active');
        }
    });
});
