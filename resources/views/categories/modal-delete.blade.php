<div class="modal fade"
     id="deleteModal{{ $category->id }}"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Konfirmasi Hapus</h5>
            </div>

            <div class="modal-body">
                Yakin ingin menghapus kategori
                <strong>{{ $category->name }}</strong>?
            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <form
                    action="{{ route('categories.destroy',$category) }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>