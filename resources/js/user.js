document.addEventListener("DOMContentLoaded", () => {
    const login = document.getElementById('loginBtn');
    const signup = document.getElementById('signupBtn');
    const lihatHewan = document.getElementById('lihatBtn');
    const pelajari = document.getElementById('pelajariBtn');
    const btn = document.getElementById('profileMenuBtn');
    const menu = document.getElementById('profileMenu');


    // === Login dan Signup Logic ===
    if (login && signup) {
        login.addEventListener('mouseenter', () => {
            login.classList.add('bg-gray-800', 'text-white');
            login.classList.remove('bg-white', 'text-gray-800');
            signup.classList.add('bg-white', 'text-gray-800');
            signup.classList.remove('bg-gray-800', 'text-white');
        });

        login.addEventListener('mouseleave', () => {
            login.classList.add('bg-white', 'text-gray-800');
            login.classList.remove('bg-gray-800', 'text-white');
            signup.classList.add('bg-gray-800', 'text-white');
            signup.classList.remove('bg-white', 'text-gray-800');
        });
    }

    // === Lihat Hewan dan Pelajari Lebih Lanjut Logic ===
    if (lihatHewan && pelajari) {
        lihatHewan.addEventListener('mouseenter', () => {
            lihatHewan.classList.add('bg-gray-800', 'text-white');
            lihatHewan.classList.remove('bg-white', 'text-gray-800');

            pelajari.classList.add('bg-white', 'text-gray-800');
            pelajari.classList.remove('bg-gray-800', 'text-white');
        });

        pelajari.addEventListener('mouseenter', () => {
            pelajari.classList.add('bg-gray-800', 'text-white');
            pelajari.classList.remove('bg-white', 'text-gray-800');

            lihatHewan.classList.add('bg-white', 'text-gray-800');
            lihatHewan.classList.remove('bg-gray-800', 'text-white');
        });
    }

    if (btn && menu) {
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    }
});
