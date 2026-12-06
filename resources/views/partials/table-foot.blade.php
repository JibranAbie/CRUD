<div class="table-foot">
    <span>
        @if ($rows->total() > 0) Menampilkan {{ $rows->firstItem() }}–{{ $rows->lastItem() }} dari {{ number_format($rows->total()) }} data @else 0 data @endif
    </span>
    {{ $rows->links('pagination.laundry') }}
</div>
