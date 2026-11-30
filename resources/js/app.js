const deleteMenuDialog = document.querySelector('#delete-menu-dialog');
const deleteMenuForm = document.querySelector('#delete-menu-form');
const deleteMenuDescription = document.querySelector('#delete-menu-description');
let deleteMenuTrigger = null;

if (deleteMenuDialog instanceof HTMLDialogElement && deleteMenuForm instanceof HTMLFormElement) {
    document.querySelectorAll('[data-delete-menu]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!(button instanceof HTMLButtonElement)) {
                return;
            }

            deleteMenuTrigger = button;
            deleteMenuForm.action = button.dataset.deleteUrl ?? '';

            if (deleteMenuDescription instanceof HTMLElement) {
                const menuName = button.dataset.menuName;
                deleteMenuDescription.textContent = menuName
                    ? `Menu “${menuName}” akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.`
                    : 'Menu ini akan dihapus dari daftar. Tindakan ini tidak bisa dibatalkan.';
            }

            deleteMenuDialog.showModal();
        });
    });

    deleteMenuDialog.querySelector('[data-close-delete-dialog]')?.addEventListener('click', () => {
        deleteMenuDialog.close();
    });

    deleteMenuDialog.addEventListener('click', (event) => {
        if (event.target === deleteMenuDialog) {
            deleteMenuDialog.close();
        }
    });

    deleteMenuDialog.addEventListener('close', () => {
        deleteMenuTrigger?.focus();
        deleteMenuTrigger = null;
    });
}
