<?php $base = ($depth ?? 1) === 0 ? '' : '../'; ?>
  </div><!-- /page-content -->
</div><!-- /main-content -->
</div><!-- /admin-layout -->

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <div class="modal-header">
      <h3><i class="fas fa-exclamation-triangle text-danger" style="margin-right:8px;"></i>Confirm Delete</h3>
      <button class="modal-close" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-body">
      <p id="deleteModalMsg" style="color:var(--text-2);font-size:0.9rem;line-height:1.6;">
        Are you sure you want to delete this item? This action cannot be undone.
      </p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeDeleteModal()"><i class="fas fa-times"></i> Cancel</button>
      <a href="#" id="deleteConfirmBtn" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</a>
    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script src="<?= $base ?>js/admin.js"></script>
<?= $extraJs ?? '' ?>
</body>
</html>
