const defaultMapCenter = [38.2466, 21.7346];
const defaultMapZoom = 14;

const offersMap = L.map("offersMap").setView(
    defaultMapCenter,
    defaultMapZoom
);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19
}).addTo(offersMap);

const activeOfferIcon = L.icon({
    iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png",
    shadowUrl: "../map/dist/images/marker-shadow.png",
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    tooltipAnchor: [12, -28],
    shadowSize: [41, 41]
});

const inactiveOfferIcon = L.icon({
    iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-grey.png",
    shadowUrl: "../map/dist/images/marker-shadow.png",
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    tooltipAnchor: [12, -28],
    shadowSize: [41, 41]
});

const userLocationIcon = L.icon({
    iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png",
    shadowUrl: "../map/dist/images/marker-shadow.png",
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    tooltipAnchor: [12, -28],
    shadowSize: [41, 41]
});

let distanceFilterEnabled = false;
let distanceFilterKm = null;

const distanceFilterToggle =
    document.getElementById("distanceFilterToggle");

const distanceFilterKmInput =
    document.getElementById("distanceFilterKm");

distanceFilterToggle.addEventListener("change", () => {
    if (distanceFilterToggle.checked && !userLocation) {
        alert("Ορίστε την τοποθεσία σας στον χάρτη.");
        distanceFilterToggle.checked = false;
        distanceFilterEnabled = false;
        return;
    }

    distanceFilterEnabled = distanceFilterToggle.checked;
    updateOffersMap();
});

distanceFilterKmInput.addEventListener("input", () => {
    distanceFilterKm =
        parseFloat(distanceFilterKmInput.value);

    updateOffersMap();
});




let offerMarkers = [];

let userLocation = null;
let userLocationMarker = null;

function setUserLocation(lat, lng) {
    userLocation = {
        lat: lat,
        lng: lng
    };

    if (userLocationMarker) {
        userLocationMarker.setLatLng([lat, lng]);
    } else {
        userLocationMarker = L.marker(
            [lat, lng],
            {
                icon: userLocationIcon
            }
        ).addTo(offersMap);
    }

    offersMap.panTo([lat, lng]);
    
    if (distanceFilterEnabled) {
        updateOffersMap();
    }
}

if ("geolocation" in navigator) {
    navigator.geolocation.getCurrentPosition(
        (position) => {
            setUserLocation(
                position.coords.latitude,
                position.coords.longitude
            );
        },
        () => {
            offersMap.setView(
                defaultMapCenter,
                defaultMapZoom
            );
        }
    );
}

offersMap.on("click", (e) => {
    setUserLocation(
        e.latlng.lat,
        e.latlng.lng
    );
});


// Distance filter logic
function getDistanceInKm(lat1, lng1, lat2, lng2) {
    const earthRadiusKm = 6371;

    const dLat =
        (lat2 - lat1) * Math.PI / 180;

    const dLng =
        (lng2 - lng1) * Math.PI / 180;

    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(lat1 * Math.PI / 180) *
        Math.cos(lat2 * Math.PI / 180) *
        Math.sin(dLng / 2) * Math.sin(dLng / 2);

    const c =
        2 * Math.atan2(
            Math.sqrt(a),
            Math.sqrt(1 - a)
        );

    return earthRadiusKm * c;
}

// Update the map with offers' location pin
function updateOffersMap() {

    if (typeof offersMap === "undefined") {
        return;
    }

    offerMarkers.forEach(marker => {
        offersMap.removeLayer(marker);
    });

    offerMarkers = [];

    availableOffersData.forEach(offer => {

        if (!offer.pickup_lat || !offer.pickup_lng) {
            return;
        }

        if (
            distanceFilterEnabled &&
            userLocation &&
            distanceFilterKm &&
            distanceFilterKm > 0
        ) {
            const distance =
                getDistanceInKm(
                    userLocation.lat,
                    userLocation.lng,
                    parseFloat(offer.pickup_lat),
                    parseFloat(offer.pickup_lng)
                );

            if (distance > distanceFilterKm) {
                return;
            }
        }

        const marker = L.marker(
            [
                offer.pickup_lat,
                offer.pickup_lng
            ],
            {
                icon: offer.status === "inactive"
                    ? inactiveOfferIcon
                    : activeOfferIcon
            }
        ).addTo(offersMap);

        marker.bindTooltip(
            `
            <strong>${offer.title}</strong><br>
            Μερίδες: ${offer.available_portions}/${offer.portions}
            `,
            {
                direction: "top",
                offset: [0, -10],
                opacity: 0.95
            }
        );

        if (offer.status === "inactive") {

            marker.bindPopup(
                `
                <strong>${offer.title}</strong><br>
                Μερίδες: ${offer.available_portions}/${offer.portions}<br>
                @${offer.username}
                `
            );

        } else {

            marker.on("click", () => {
                openOfferDetails(offer);
            });

        }

        offerMarkers.push(marker);
    });

}
