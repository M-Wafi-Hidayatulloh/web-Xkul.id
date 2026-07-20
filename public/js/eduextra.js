function switchPortal(role) {
    const studentForm = document.getElementById('student-form');
    const adminForm = document.getElementById('admin-form');
    const studentTab = document.getElementById('student-tab');
    const adminTab = document.getElementById('admin-tab');
    if (role === 'student') {
        studentForm.classList.remove('hidden-form');
        studentForm.classList.add('active-form');
        adminForm.classList.remove('active-form');
        adminForm.classList.add('hidden-form');
        studentTab.classList.add('text-primary', 'border-primary');
        studentTab.classList.remove('text-on-surface-variant');
        adminTab.classList.remove('text-primary', 'border-primary');
        adminTab.classList.add('text-on-surface-variant');
    } else {
        adminForm.classList.remove('hidden-form');
        adminForm.classList.add('active-form');
        studentForm.classList.remove('active-form');
        studentForm.classList.add('hidden-form');
        adminTab.classList.add('text-primary', 'border-primary');
        adminTab.classList.remove('text-on-surface-variant');
        studentTab.classList.remove('text-primary', 'border-primary');
        studentTab.classList.add('text-on-surface-variant');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input').forEach(function (input) {
        input.addEventListener('focus', function () {
            var icon = input.parentElement.querySelector('.material-symbols-outlined');
            if (icon) icon.style.color = '#00236f';
        });
        input.addEventListener('blur', function () {
            var icon = input.parentElement.querySelector('.material-symbols-outlined');
            if (icon) icon.style.color = '#757682';
        });
    });
    document.querySelectorAll('button, a').forEach(function (el) {
        el.addEventListener('mousedown', function () { el.classList.add('scale-95'); });
        el.addEventListener('mouseup', function () { el.classList.remove('scale-95'); });
        el.addEventListener('mouseleave', function () { el.classList.remove('scale-95'); });
    });
    var searchInput = document.querySelector('header input[type="text"]');
    if (searchInput) {
        searchInput.addEventListener('focus', function () {
            var parent = searchInput.closest('.rounded-full') || searchInput.parentElement;
            if (parent) parent.classList.add('ring-2', 'ring-primary/20');
        });
        searchInput.addEventListener('blur', function () {
            var parent = searchInput.closest('.rounded-full') || searchInput.parentElement;
            if (parent) parent.classList.remove('ring-2', 'ring-primary/20');
        });
    }
    var header = document.querySelector('header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                header.classList.add('shadow-md');
                header.classList.remove('border-b');
            } else {
                header.classList.remove('shadow-md');
                header.classList.add('border-b');
            }
        });
    }
    var adminSearch = document.querySelector('main input[type="text"]');
    if (adminSearch) {
        adminSearch.addEventListener('focus', function () {
            adminSearch.parentElement.classList.add('w-96');
            adminSearch.parentElement.classList.remove('w-72');
        });
        adminSearch.addEventListener('blur', function () {
            adminSearch.parentElement.classList.remove('w-96');
            adminSearch.parentElement.classList.add('w-72');
        });
    }
});
