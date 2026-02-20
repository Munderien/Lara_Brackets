document.addEventListener('DOMContentLoaded', () => {

    function ConfirmDelete(title, msg, onConfirm) {

        // Prevent multiple dialogs
        if (document.querySelector('.dialog-overlay')) return;

        const modalHTML = `
        <div class="dialog-overlay">
            <div class="dialog">
                <header>
                    <strong>${title}</strong>
                    <span class="dialog-close" style="cursor:pointer;">✕</span>
                </header>

                <div class="dialog-msg">
                    <p>${msg}</p>
                </div>

                <footer>
                    <button type="button" class="button-default cancel-btn">Cancel</button>
                    <button type="button" class="button-danger confirm-btn">Delete</button>
                </footer>
            </div>
        </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);

        const overlay = document.querySelector('.dialog-overlay');
        const dialog = overlay.querySelector('.dialog');

        // Show overlay as flex (centers dialog)
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';

        const confirmBtn = overlay.querySelector('.confirm-btn');
        const cancelBtn = overlay.querySelector('.cancel-btn');
        const closeBtn = overlay.querySelector('.dialog-close');

        function closeModal() {
            overlay.remove();
            document.removeEventListener('keydown', escListener);
        }

        confirmBtn.addEventListener('click', () => {
            onConfirm();
            closeModal();
        });

        cancelBtn.addEventListener('click', closeModal);
        closeBtn.addEventListener('click', closeModal);

        // Close when clicking outside dialog
        overlay.addEventListener('click', (e) => {
            if (!dialog.contains(e.target)) {
                closeModal();
            }
        });

        // ESC key closes dialog
        function escListener(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        }

        document.addEventListener('keydown', escListener);
    }


    // Attach delete logic to buttons
    document.querySelectorAll('.delete-btn').forEach(button => {

        button.addEventListener('click', (e) => {
            e.preventDefault();

            const id = button.dataset.id;
            const name = button.dataset.name || 'this item';

            ConfirmDelete(
                'Delete tournament',
                `Are you sure you want to delete "${name}"?`,
                () => {
                    const form = document.getElementById('deleteForm');
                    if (!form) {
                        console.error('deleteForm not found');
                        return;
                    }

                    form.action = `/delete_tourney/${id}`;
                    form.submit();
                }
            );
        });

    });

});