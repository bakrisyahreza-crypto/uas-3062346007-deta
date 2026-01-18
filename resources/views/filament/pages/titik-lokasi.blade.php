<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div id="map" style="height: 600px; border-radius: 8px;"></div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Daftar Lokasi Pendaftaran</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                 Nomor Identitas
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               nama
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                               Nomor Telepon
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Koordinat
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($this->getViewData()['pendaftarans'] as $pendaftaran)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $pendaftaran['nomor_identitas'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $pendaftaran['nama'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $pendaftaran['email'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $pendaftaran['latitude'] }}, {{ $pendaftaran['longitude'] }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>
    <style>
        .leaflet-popup-content {
            margin: 13px 19px;
            line-height: 1.4;
        }
        .leaflet-popup-content h4 {
            margin: 0 0 8px 0;
            font-weight: 600;
            font-size: 16px;
        }
        .leaflet-popup-content p {
            margin: 4px 0;
            font-size: 13px;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize the map
            const map = L.map('map').setView([3.2894769, 112.768845], 13);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19,
            }).addTo(map);

            // Get formulir data
            const pendaftarans = @js($this->getViewData()['pendaftarans']);

            // Add markers for each formulir
            pendaftarans.forEach(function (pendaftaran) {
                const marker = L.marker([pendaftaran.latitude, pendaftaran.longitude]).addTo(map);

                const popupContent = `
                    <div>
                        <h4>${pendaftaran.nama}</h4>
                        <p><strong>nomor Identitas:</strong> ${pendaftaran.nomor_identitas}</p>
                        <p><strong>nama:</strong> ${pendaftaran.nama}</p>
                        <p><strong>Email:</strong> ${pendaftaran.email}</p>
                        <p><strong>Koordinat:</strong> ${pendaftaran.latitude}, ${pendaftaran.longitude}</p>
                    </div>
                `;

                marker.bindPopup(popupContent);
            });

            // Fit bounds to show all markers
            if (pendaftarans.length > 0) {
                const bounds = L.latLngBounds(pendaftran.map(p => [p.latitude, p.longitude]));
                map.fitBounds(bounds, { padding: [50, 50] });
            }
        });
    </script>
    @endpush
</x-filament-panels::page>