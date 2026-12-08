@php($warna = ['tersedia' => 'success', 'dipesan' => 'warning', 'terjual' => 'secondary'][$status] ?? 'secondary')
<span class="badge bg-{{ $warna }} text-capitalize">{{ $status }}</span>
