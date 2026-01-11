</main> <footer class="mt-auto py-3 bg-white border-top">
    <div class="container-fluid text-center">
        <span class="text-muted small">© 2026 Salnazi POS System • Developed By : <a href='https://jafmarketplace.in' target='_blank' >JA Square Marketplace</a></span>
    </div>
</footer>

<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content glass-card border-0 shadow-lg">
            <div class="modal-body text-center p-4">
                <div class="text-danger mb-3">
                    <span class="material-icons-outlined" style="font-size: 48px;">warning_amber</span>
                </div>
                <h5 class="fw-bold">Are you sure?</h5>
                <p class="text-muted small">This action cannot be undone. Do you really want to delete this record?</p>
                
                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-light btn-m3 w-100" data-bs-dismiss="modal">Cancel</button>
                    <a id="confirmDeleteBtn" href="#" class="btn btn-danger btn-m3 w-100">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
/**
 * Global function to trigger the delete confirmation modal
 * @param {string} url - The URL to redirect to if confirmed
 */
function confirmDelete(url) {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    document.getElementById('confirmDeleteBtn').setAttribute('href', url);
    deleteModal.show();
}

// Global UI Initialization
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips or other global Bootstrap components if needed
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>

</body>
</html>