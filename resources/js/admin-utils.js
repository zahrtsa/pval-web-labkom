/**
 * ====================================
 * ADMIN UTILITY FUNCTIONS
 * ====================================
 */

/**
 * Toggle Password Visibility
 * @param {string} inputId - ID of password input
 * @param {string} iconId - ID of toggle icon
 */
window.togglePassword = function (inputId = "password", iconId = "toggleIcon") {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(iconId);

    if (passwordInput && toggleIcon) {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }
};

/**
 * SweetAlert Confirm Delete
 * @param {string} formId - ID of the delete form
 * @param {string} itemName - Name of item to delete
 * @param {string} itemType - Type of item (e.g., 'Mahasiswa', 'Lab', 'Komputer')
 */
window.confirmDelete = function (formId, itemName, itemType = "item") {
    Swal.fire({
        title: `Hapus ${itemType}?`,
        html: `Yakin ingin menghapus <strong>${itemName}</strong>?<br><small class="text-gray-500">Data tidak dapat dikembalikan!</small>`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: '<i class="fas fa-trash mr-1"></i> Ya, Hapus!',
        cancelButtonText: '<i class="fas fa-times mr-1"></i> Batal',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
};

/**
 * SweetAlert Success Toast
 * @param {string} message
 */
window.showSuccessToast = function (message) {
    Swal.fire({
        icon: "success",
        title: "Berhasil!",
        text: message,
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
};

/**
 * SweetAlert Error Toast
 * @param {string} message
 */
window.showErrorToast = function (message) {
    Swal.fire({
        icon: "error",
        title: "Gagal!",
        text: message,
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
};

/**
 * Auto show success/error messages dari session
 */
document.addEventListener("DOMContentLoaded", function () {
    // Cek apakah ada session success
    const successMessage = document.querySelector("[data-success-message]");
    if (successMessage) {
        const message = successMessage.getAttribute("data-success-message");
        Swal.fire({
            icon: "success",
            title: "Berhasil!",
            text: message,
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: "top-end",
        });
    }

    // Cek apakah ada session error
    const errorMessage = document.querySelector("[data-error-message]");
    if (errorMessage) {
        const message = errorMessage.getAttribute("data-error-message");
        Swal.fire({
            icon: "error",
            title: "Gagal!",
            text: message,
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: "top-end",
        });
    }
});
