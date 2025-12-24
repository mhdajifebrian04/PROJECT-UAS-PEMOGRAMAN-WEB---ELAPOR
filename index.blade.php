<td class="border p-3">
    @if($report->file_pendukung)
        <a href="{{ asset('storage/uploads/' . $report->file_pendukung) }}" target="_blank" class="text-blue-500 underline">Lihat Bukti</a>
    @else
        -
    @endif
</td>
