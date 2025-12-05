<?php 
$title = 'Edit Address';
ob_start(); 
?>

<div class="page-header">
    <h1>Edit Address</h1>
    <a href="/addresses" class="btn btn-secondary">Back to Addresses</a>
</div>

<div class="card">
    <form method="POST" action="/addresses/edit/<?= $address->getGuid() ?>">
        <div class="form-group">
            <label for="label">Address Label *</label>
            <input
                type="text"
                id="label"
                name="label"
                placeholder="e.g., Home, Office, Warehouse"
                value="<?= htmlspecialchars($_POST['label'] ?? $address->getLabel()) ?>"
                required
            >
            <small>Give this address a memorable name</small>
        </div>

        <div class="form-group">
            <label for="address">Full Address *</label>
            <textarea
                id="address"
                name="address"
                rows="3"
                placeholder="Enter full street address"
                required
            ><?= htmlspecialchars($_POST['address'] ?? $address->getAddress()) ?></textarea>
        </div>

        <div class="form-group">
            <label>Location Picker (Optional)</label>
            <button type="button" class="btn btn-secondary" id="pickLocationBtn">Pick Location on Map</button>
            <small>Click to select coordinates using Google Maps</small>
            <div id="geolocationStatus" style="margin-top: 10px; padding: 10px; border-radius: 4px; display: none;"></div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="lat">Latitude (Optional)</label>
                <input
                    type="text"
                    id="lat"
                    name="lat"
                    placeholder="e.g., 40.7128"
                    value="<?= htmlspecialchars($_POST['lat'] ?? $address->getLat() ?? '') ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label for="lng">Longitude (Optional)</label>
                <input
                    type="text"
                    id="lng"
                    name="lng"
                    placeholder="e.g., -74.0060"
                    value="<?= htmlspecialchars($_POST['lng'] ?? $address->getLng() ?? '') ?>"
                    readonly
                >
            </div>
        </div>

        <!-- Map Modal -->
        <div id="mapModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000;">
            <div style="position: relative; width: 90%; max-width: 800px; height: 80%; margin: 2% auto; background: white; border-radius: 8px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="margin: 0;">Pick Location on Map</h3>
                    <div>
                        <button type="button" id="useMyLocationBtn" style="background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; margin-right: 10px;">Use My Location</button>
                        <button type="button" id="closeMapBtn" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">Close</button>
                    </div>
                </div>
                <div id="map" style="width: 100%; height: calc(100% - 100px); border-radius: 4px;"></div>
                <div style="margin-top: 15px; text-align: right;">
                    <button type="button" id="confirmLocationBtn" class="btn btn-primary">Confirm Location</button>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="contact_name">Contact Name *</label>
            <input
                type="text"
                id="contact_name"
                name="contact_name"
                placeholder="Name of person at this address"
                value="<?= htmlspecialchars($_POST['contact_name'] ?? $address->getContactName()) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="contact_phone">Contact Phone *</label>
            <input
                type="tel"
                id="contact_phone"
                name="contact_phone"
                placeholder="e.g., +1234567890"
                value="<?= htmlspecialchars($_POST['contact_phone'] ?? $address->getContactPhone()) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input
                    type="checkbox"
                    name="is_default"
                    value="1"
                    <?= (isset($_POST['is_default']) || $address->getIsDefault()) ? 'checked' : '' ?>
                >
                Set as default address
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Address</button>
            <a href="/addresses" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?= env('GOOGLE_MAPS_API_KEY') ?>&loading=async&callback=initGoogleMaps"></script>
<script>
let map;
let marker;
let currentLocationMarker;
let selectedLocation = null;
let mapsLoaded = false;

// Callback function when Google Maps API is loaded (must be global)
window.initGoogleMaps = function() {
    mapsLoaded = true;
    console.log('Google Maps API loaded successfully');
};

// Function to get user's current location
function getUserLocation() {
    if (!navigator.geolocation) {
        showGeolocationStatus('Geolocation is not supported by your browser', 'error');
        return;
    }

    showGeolocationStatus('Getting your location...', 'info');

    navigator.geolocation.getCurrentPosition(
        function(position) {
            const userLocation = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            showGeolocationStatus('Location found!', 'success');

            if (map) {
                map.setCenter(userLocation);
                map.setZoom(15);

                // Remove old current location marker if exists
                if (currentLocationMarker) {
                    currentLocationMarker.setMap(null);
                }

                // Place a marker at user's current location for reference
                currentLocationMarker = new google.maps.Marker({
                    position: userLocation,
                    map: map,
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 8,
                        fillColor: '#4285F4',
                        fillOpacity: 1,
                        strokeColor: '#ffffff',
                        strokeWeight: 2
                    },
                    title: 'Your current location'
                });
            }

            setTimeout(() => {
                const statusEl = document.getElementById('geolocationStatus');
                if (statusEl) statusEl.style.display = 'none';
            }, 3000);
        },
        function(error) {
            let errorMessage = 'Unable to retrieve your location. ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMessage += 'Permission denied. Please enable location access.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMessage += 'Location information unavailable.';
                    break;
                case error.TIMEOUT:
                    errorMessage += 'Location request timed out.';
                    break;
                default:
                    errorMessage += 'An unknown error occurred.';
            }
            showGeolocationStatus(errorMessage, 'error');
            console.error('Geolocation error:', error);
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
}

function showGeolocationStatus(message, type) {
    const statusEl = document.getElementById('geolocationStatus');
    if (!statusEl) return;

    statusEl.textContent = message;
    statusEl.style.display = 'block';

    // Set color based on type
    if (type === 'error') {
        statusEl.style.backgroundColor = '#f8d7da';
        statusEl.style.color = '#721c24';
        statusEl.style.border = '1px solid #f5c6cb';
    } else if (type === 'success') {
        statusEl.style.backgroundColor = '#d4edda';
        statusEl.style.color = '#155724';
        statusEl.style.border = '1px solid #c3e6cb';
    } else {
        statusEl.style.backgroundColor = '#d1ecf1';
        statusEl.style.color = '#0c5460';
        statusEl.style.border = '1px solid #bee5eb';
    }
}

// Initialize map when modal opens
function initMap() {
    // Get existing coordinates or use default
    const existingLat = parseFloat(document.getElementById('lat').value);
    const existingLng = parseFloat(document.getElementById('lng').value);
    const defaultLocation = { lat: 36.04498357617492, lng: 14.23891147637663 };

    // If there are existing coordinates, use them
    if (!isNaN(existingLat) && !isNaN(existingLng)) {
        const initialLocation = { lat: existingLat, lng: existingLng };

        map = new google.maps.Map(document.getElementById('map'), {
            center: initialLocation,
            zoom: 15,
            mapTypeControl: true,
            streetViewControl: false
        });

        map.addListener('click', function(event) {
            placeMarker(event.latLng);
        });

        placeMarker(new google.maps.LatLng(existingLat, existingLng));
    } else {
        // No existing coordinates - try to get user's location first
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };

                    map = new google.maps.Map(document.getElementById('map'), {
                        center: userLocation,
                        zoom: 15,
                        mapTypeControl: true,
                        streetViewControl: false
                    });

                    map.addListener('click', function(event) {
                        placeMarker(event.latLng);
                    });

                    // Show current location marker
                    new google.maps.Marker({
                        position: userLocation,
                        map: map,
                        icon: {
                            path: google.maps.SymbolPath.CIRCLE,
                            scale: 8,
                            fillColor: '#4285F4',
                            fillOpacity: 1,
                            strokeColor: '#ffffff',
                            strokeWeight: 2
                        },
                        title: 'Your current location'
                    });
                },
                function(error) {
                    // Fallback to default location if geolocation fails
                    console.log('Geolocation unavailable, using default location');
                    map = new google.maps.Map(document.getElementById('map'), {
                        center: defaultLocation,
                        zoom: 13,
                        mapTypeControl: true,
                        streetViewControl: false
                    });

                    map.addListener('click', function(event) {
                        placeMarker(event.latLng);
                    });
                },
                { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
            );
        } else {
            // Browser doesn't support geolocation
            map = new google.maps.Map(document.getElementById('map'), {
                center: defaultLocation,
                zoom: 13,
                mapTypeControl: true,
                streetViewControl: false
            });

            map.addListener('click', function(event) {
                placeMarker(event.latLng);
            });
        }
    }
}

// Place or move marker on map
function placeMarker(location) {
    if (marker) {
        marker.setPosition(location);
    } else {
        marker = new google.maps.Marker({
            position: location,
            map: map,
            draggable: true
        });

        // Update location when marker is dragged
        marker.addListener('dragend', function(event) {
            selectedLocation = {
                lat: event.latLng.lat(),
                lng: event.latLng.lng()
            };
        });
    }

    selectedLocation = {
        lat: location.lat(),
        lng: location.lng()
    };
}

// Modal controls
document.getElementById('pickLocationBtn').addEventListener('click', function() {
    document.getElementById('mapModal').style.display = 'block';

    // Initialize map on first open
    if (!map && mapsLoaded) {
        initMap();
    } else if (!mapsLoaded) {
        console.log('Waiting for Google Maps to load...');
        const checkMaps = setInterval(() => {
            if (mapsLoaded) {
                clearInterval(checkMaps);
                initMap();
            }
        }, 100);
    }
});

document.getElementById('closeMapBtn').addEventListener('click', function() {
    document.getElementById('mapModal').style.display = 'none';
});

document.getElementById('useMyLocationBtn').addEventListener('click', function() {
    getUserLocation();
});

document.getElementById('confirmLocationBtn').addEventListener('click', function() {
    if (selectedLocation) {
        document.getElementById('lat').value = selectedLocation.lat.toFixed(8);
        document.getElementById('lng').value = selectedLocation.lng.toFixed(8);
        document.getElementById('mapModal').style.display = 'none';
    } else {
        alert('Please click on the map to select a location first.');
    }
});

// Close modal when clicking outside
document.getElementById('mapModal').addEventListener('click', function(event) {
    if (event.target === this) {
        this.style.display = 'none';
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>