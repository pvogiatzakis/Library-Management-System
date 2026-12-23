var latitude = 39.6369;
var longitude = 22.4170;

var map = L.map('map').setView(
    [latitude, longitude], 16
);

L.tileLayer(
    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }
).addTo(map);

L.marker([latitude, longitude])
    .addTo(map)
    .bindPopup('Δημοτική Βιβλιοθήκη Λάρισας')
    .openPopup();