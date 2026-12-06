<dialog class="modal" id="confirm-dialog" aria-labelledby="confirm-title">
    <form method="POST" action="">
        @csrf
        @method('DELETE')
        <h3 id="confirm-title">Hapus data?</h3>
        <p class="muted">Anda akan menghapus <strong data-confirm-label></strong>. Tindakan ini tidak dapat dibatalkan.</p>
        <p class="muted" data-confirm-note></p>
        <div class="actions">
            <button type="button" class="btn btn-ghost" data-dialog-close>Batal</button>
            <button type="submit" class="btn btn-danger"><x-icon name="trash" /> Ya, hapus</button>
        </div>
    </form>
</dialog>