document.addEventListener("DOMContentLoaded", () => {
    console.log("Simple E-Commerce Ready!");

    // konfirmasi sebelum logout
    const logoutLink = document.querySelector("#logout");
    if (logoutLink) {
        logoutLink.addEventListener("click", (e) => {
            if (!confirm("Yakin ingin logout?")) {
                e.preventDefault();
            }
        });
    }

    // konfirmasi checkout
    const checkoutForm = document.querySelector("#checkoutForm");
    if (checkoutForm) {
        checkoutForm.addEventListener("submit", (e) => {
            if (!confirm("Pesan sekarang?")) {
                e.preventDefault();
            }
        });
    }

    // validasi form register & login
    const userForms = document.querySelectorAll("form");
    userForms.forEach(form => {
        form.addEventListener("submit", (e) => {
            const inputs = form.querySelectorAll("input[required]");
            for (let inp of inputs) {
                if (!inp.value.trim()) {
                    alert("Semua field harus diisi!");
                    e.preventDefault();
                    return;
                }
            }
        });
    });

    // notifikasi ketika beli produk
    const beliLinks = document.querySelectorAll(".beli");
    beliLinks.forEach(link => {
        link.addEventListener("click", () => {
            alert("Produk berhasil ditambahkan ke keranjang!");
        });
    });
});
