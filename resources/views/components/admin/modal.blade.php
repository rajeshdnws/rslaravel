<div id="erp-confirm-modal" class="erp-modal-backdrop" data-confirm-modal hidden role="dialog" aria-modal="true" aria-labelledby="erp-confirm-title">
    <div class="erp-modal-card">
        <div style="display:flex; align-items:flex-start; gap:12px;">
            <span class="erp-stat-icon erp-stat-icon--red" style="flex-shrink:0;">
                <x-admin.icon name="alert" :size="20" />
            </span>
            <div>
                <h3 id="erp-confirm-title" data-confirm-title>Confirm Action</h3>
                <p data-confirm-message>Are you sure you want to proceed with this action?</p>
            </div>
        </div>
        <div class="erp-modal-actions">
            <button type="button" class="admin-button secondary" data-confirm-cancel>Cancel</button>
            <button type="button" class="admin-button btn-danger" data-confirm-proceed>Confirm</button>
        </div>
    </div>
</div>
