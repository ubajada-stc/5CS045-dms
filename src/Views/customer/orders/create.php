<?php 
$title = 'Create New Order';
ob_start(); 
?>

<div class="page-header">
    <h1>Create New Order</h1>
    <a href="/orders" class="btn btn-secondary">Back to Orders</a>
</div>

<!-- Validation Messages Container -->
<div id="validationMessages"></div>

<form method="POST" action="/orders/create" id="orderForm">
    
    <!-- Pickup Information -->
    <div class="card">
        <div class="card-header">
            <h2>📍 Pickup Information</h2>
            <p class="helper-text">Leave empty to use default warehouse location</p>
        </div>
        
        <?php if (!empty($addresses)): ?>
        <div class="form-group">
            <label>Use Saved Address (Optional):</label>
            <select class="address-select" id="pickupAddressSelect">
                <option value="">-- Select Address or Enter Manually --</option>
                <?php foreach ($addresses as $addr): ?>
                    <option
                        data-address="<?= htmlspecialchars($addr->getAddress()) ?>"
                        data-lat="<?= htmlspecialchars($addr->getLat() ?? '') ?>"
                        data-lng="<?= htmlspecialchars($addr->getLng() ?? '') ?>"
                        data-contact="<?= htmlspecialchars($addr->getContactName()) ?>"
                        data-phone="<?= htmlspecialchars($addr->getContactPhone()) ?>">
                        <?= htmlspecialchars($addr->getLabel()) ?> - <?= htmlspecialchars($addr->getAddress()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        
        <div class="form-group">
            <label for="pickup_address">Pickup Address:</label>
            <textarea
                id="pickup_address"
                name="pickup_address"
                rows="2"
                placeholder="Leave empty to use default warehouse"
            ><?= htmlspecialchars($_POST['pickup_address'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Location Picker (Optional):</label>
            <button type="button" class="btn btn-secondary" id="pickupLocationBtn">Pick Pickup Location on Map</button>
            <small>Click to select coordinates using Google Maps</small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="pickup_lat">Latitude:</label>
                <input
                    type="number"
                    step="0.000001"
                    id="pickup_lat"
                    name="pickup_lat"
                    placeholder="Optional"
                    value="<?= htmlspecialchars($_POST['pickup_lat'] ?? '') ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label for="pickup_lng">Longitude:</label>
                <input
                    type="number"
                    step="0.000001"
                    id="pickup_lng"
                    name="pickup_lng"
                    placeholder="Optional"
                    value="<?= htmlspecialchars($_POST['pickup_lng'] ?? '') ?>"
                    readonly
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="pickup_contact_name">Contact Name:</label>
                <input 
                    type="text" 
                    id="pickup_contact_name" 
                    name="pickup_contact_name"
                    placeholder="Optional"
                    value="<?= htmlspecialchars($_POST['pickup_contact_name'] ?? '') ?>"
                >
            </div>

            <div class="form-group">
                <label for="pickup_contact_phone">Contact Phone:</label>
                <input 
                    type="tel" 
                    id="pickup_contact_phone" 
                    name="pickup_contact_phone"
                    placeholder="Optional"
                    value="<?= htmlspecialchars($_POST['pickup_contact_phone'] ?? '') ?>"
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="scheduled_pickup_time">Scheduled Pickup Time:</label>
                <input
                    type="datetime-local"
                    id="scheduled_pickup_time"
                    name="scheduled_pickup_time"
                    value="<?= htmlspecialchars($_POST['scheduled_pickup_time'] ?? '') ?>"
                >
                <small>When should the package be picked up? (Optional)</small>
            </div>

    </div>

    <!-- Delivery Information -->
    <div class="card">
        <div class="card-header">
            <h2>🎯 Delivery Information</h2>
            <p class="helper-text">Required - Where should the package be delivered?</p>
        </div>
        
        <?php if (!empty($addresses)): ?>
        <div class="form-group">
            <label>Use Saved Address:</label>
            <select class="address-select" id="deliveryAddressSelect">
                <option value="">-- Select Address or Enter Manually --</option>
                <?php foreach ($addresses as $addr): ?>
                    <option
                        data-address="<?= htmlspecialchars($addr->getAddress()) ?>"
                        data-lat="<?= htmlspecialchars($addr->getLat() ?? '') ?>"
                        data-lng="<?= htmlspecialchars($addr->getLng() ?? '') ?>"
                        data-contact="<?= htmlspecialchars($addr->getContactName()) ?>"
                        data-phone="<?= htmlspecialchars($addr->getContactPhone()) ?>">
                        <?= htmlspecialchars($addr->getLabel()) ?> - <?= htmlspecialchars($addr->getAddress()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        
        <div class="form-group">
            <label for="delivery_address">Delivery Address: *</label>
            <textarea
                id="delivery_address"
                name="delivery_address"
                rows="2"
                placeholder="Enter full delivery address"
                required
            ><?= htmlspecialchars($_POST['delivery_address'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Location Picker (Optional):</label>
            <button type="button" class="btn btn-secondary" id="deliveryLocationBtn">Pick Delivery Location on Map</button>
            <small>Click to select coordinates using Google Maps</small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="delivery_lat">Latitude:</label>
                <input
                    type="number"
                    step="0.000001"
                    id="delivery_lat"
                    name="delivery_lat"
                    placeholder="Optional"
                    value="<?= htmlspecialchars($_POST['delivery_lat'] ?? '') ?>"
                    readonly
                >
            </div>

            <div class="form-group">
                <label for="delivery_lng">Longitude:</label>
                <input
                    type="number"
                    step="0.000001"
                    id="delivery_lng"
                    name="delivery_lng"
                    placeholder="Optional"
                    value="<?= htmlspecialchars($_POST['delivery_lng'] ?? '') ?>"
                    readonly
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="delivery_contact_name">Contact Name: *</label>
                <input 
                    type="text" 
                    id="delivery_contact_name" 
                    name="delivery_contact_name"
                    placeholder="Who will receive the package?"
                    value="<?= htmlspecialchars($_POST['delivery_contact_name'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="delivery_contact_phone">Contact Phone: *</label>
                <input 
                    type="tel" 
                    id="delivery_contact_phone" 
                    name="delivery_contact_phone"
                    placeholder="+1234567890"
                    value="<?= htmlspecialchars($_POST['delivery_contact_phone'] ?? '') ?>"
                    required
                >
            </div>
        </div>

        <div class="form-group">
                <label for="scheduled_delivery_time">Scheduled Delivery Time:</label>
                <input
                    type="datetime-local"
                    id="scheduled_delivery_time"
                    name="scheduled_delivery_time"
                    value="<?= htmlspecialchars($_POST['scheduled_delivery_time'] ?? '') ?>"
                >
                <small>When should the package be delivered? (Optional)</small>
            </div>

    </div>

    <!-- Package Details -->
    <div class="card">
        <div class="card-header">
            <h2>📦 Package Details</h2>
            <p class="helper-text">Optional - Provide package information if available</p>
        </div>
        
        <div class="form-group">
            <label for="package_description">Package Description:</label>
            <textarea 
                id="package_description" 
                name="package_description" 
                rows="3"
                placeholder="What's being delivered? (Optional)"
            ><?= htmlspecialchars($_POST['package_description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="package_weight">Weight (kg):</label>
                <input 
                    type="number" 
                    step="0.1" 
                    id="package_weight" 
                    name="package_weight"
                    placeholder="e.g., 2.5"
                    value="<?= htmlspecialchars($_POST['package_weight'] ?? '') ?>"
                >
            </div>

            <div class="form-group">
                <label for="package_size">Package Size:</label>
                <select id="package_size" name="package_size">
                    <option value="">-- Select Size --</option>
                    <option value="small" <?= ($_POST['package_size'] ?? '') === 'small' ? 'selected' : '' ?>>
                        Small (fits in hand)
                    </option>
                    <option value="medium" <?= ($_POST['package_size'] ?? '') === 'medium' ? 'selected' : '' ?>>
                        Medium (shoebox size)
                    </option>
                    <option value="large" <?= ($_POST['package_size'] ?? '') === 'large' ? 'selected' : '' ?>>
                        Large (requires two hands)
                    </option>
                    <option value="extra_large" <?= ($_POST['package_size'] ?? '') === 'extra_large' ? 'selected' : '' ?>>
                        Extra Large (bulky item)
                    </option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="special_instructions">Special Instructions:</label>
            <textarea 
                id="special_instructions" 
                name="special_instructions" 
                rows="3"
                placeholder="Any special handling or delivery instructions (Optional)"
            ><?= htmlspecialchars($_POST['special_instructions'] ?? '') ?></textarea>
        </div>

        

            
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-large">Create Order</button>
        <a href="/orders" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<!-- Pickup Map Modal -->
<div id="pickupMapModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000;">
    <div style="position: relative; width: 90%; max-width: 800px; height: 80%; margin: 2% auto; background: white; border-radius: 8px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0;">Pick Pickup Location on Map</h3>
            <div>
                <button type="button" id="pickupUseMyLocationBtn" style="background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; margin-right: 10px;">Use My Location</button>
                <button type="button" id="pickupCloseMapBtn" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">Close</button>
            </div>
        </div>
        <div id="pickupMap" style="width: 100%; height: calc(100% - 100px); border-radius: 4px;"></div>
        <div style="margin-top: 15px; text-align: right;">
            <button type="button" id="pickupConfirmLocationBtn" class="btn btn-primary">Confirm Location</button>
        </div>
    </div>
</div>

<!-- Delivery Map Modal -->
<div id="deliveryMapModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000;">
    <div style="position: relative; width: 90%; max-width: 800px; height: 80%; margin: 2% auto; background: white; border-radius: 8px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0;">Pick Delivery Location on Map</h3>
            <div>
                <button type="button" id="deliveryUseMyLocationBtn" style="background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; margin-right: 10px;">Use My Location</button>
                <button type="button" id="deliveryCloseMapBtn" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">Close</button>
            </div>
        </div>
        <div id="deliveryMap" style="width: 100%; height: calc(100% - 100px); border-radius: 4px;"></div>
        <div style="margin-top: 15px; text-align: right;">
            <button type="button" id="deliveryConfirmLocationBtn" class="btn btn-primary">Confirm Location</button>
        </div>
    </div>
</div>

<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?= env('GOOGLE_MAPS_API_KEY') ?>&loading=async&callback=initializeMaps"></script>
<script>
// Google Maps variables
let pickupMap, deliveryMap;
let pickupMarker, deliveryMarker;
let pickupCurrentLocationMarker, deliveryCurrentLocationMarker;
let pickupSelectedLocation = null;
let deliverySelectedLocation = null;
let mapsLoaded = false;

// Callback function when Google Maps API is loaded (must be global)
window.initializeMaps = function() {
    mapsLoaded = true;
    console.log('Google Maps API loaded successfully');
};

// Function to get user's current location for pickup
function getPickupUserLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {
            const userLocation = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            if (pickupMap) {
                pickupMap.setCenter(userLocation);
                pickupMap.setZoom(15);

                if (pickupCurrentLocationMarker) {
                    pickupCurrentLocationMarker.setMap(null);
                }

                pickupCurrentLocationMarker = new google.maps.Marker({
                    position: userLocation,
                    map: pickupMap,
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
        },
        function(error) {
            console.error('Geolocation error:', error);
            alert('Unable to retrieve your location');
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}

// Function to get user's current location for delivery
function getDeliveryUserLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {
            const userLocation = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            if (deliveryMap) {
                deliveryMap.setCenter(userLocation);
                deliveryMap.setZoom(15);

                if (deliveryCurrentLocationMarker) {
                    deliveryCurrentLocationMarker.setMap(null);
                }

                deliveryCurrentLocationMarker = new google.maps.Marker({
                    position: userLocation,
                    map: deliveryMap,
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
        },
        function(error) {
            console.error('Geolocation error:', error);
            alert('Unable to retrieve your location');
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}

// Initialize pickup map
function initPickupMap() {
    const defaultLocation = { lat: 36.04498357617492, lng: 14.23891147637663 };

    // Try to get user's location first, then initialize map
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                pickupMap = new google.maps.Map(document.getElementById('pickupMap'), {
                    center: userLocation,
                    zoom: 15,
                    mapTypeControl: true,
                    streetViewControl: false
                });

                pickupMap.addListener('click', function(event) {
                    placePickupMarker(event.latLng);
                });

                // Show current location marker
                new google.maps.Marker({
                    position: userLocation,
                    map: pickupMap,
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
                pickupMap = new google.maps.Map(document.getElementById('pickupMap'), {
                    center: defaultLocation,
                    zoom: 13,
                    mapTypeControl: true,
                    streetViewControl: false
                });

                pickupMap.addListener('click', function(event) {
                    placePickupMarker(event.latLng);
                });
            },
            { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
        );
    } else {
        // Browser doesn't support geolocation
        pickupMap = new google.maps.Map(document.getElementById('pickupMap'), {
            center: defaultLocation,
            zoom: 13,
            mapTypeControl: true,
            streetViewControl: false
        });

        pickupMap.addListener('click', function(event) {
            placePickupMarker(event.latLng);
        });
    }
}

// Initialize delivery map
function initDeliveryMap() {
    const defaultLocation = { lat: 36.04498357617492, lng: 14.23891147637663 };

    // Try to get user's location first, then initialize map
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                deliveryMap = new google.maps.Map(document.getElementById('deliveryMap'), {
                    center: userLocation,
                    zoom: 15,
                    mapTypeControl: true,
                    streetViewControl: false
                });

                deliveryMap.addListener('click', function(event) {
                    placeDeliveryMarker(event.latLng);
                });

                // Show current location marker
                new google.maps.Marker({
                    position: userLocation,
                    map: deliveryMap,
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
                deliveryMap = new google.maps.Map(document.getElementById('deliveryMap'), {
                    center: defaultLocation,
                    zoom: 13,
                    mapTypeControl: true,
                    streetViewControl: false
                });

                deliveryMap.addListener('click', function(event) {
                    placeDeliveryMarker(event.latLng);
                });
            },
            { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
        );
    } else {
        // Browser doesn't support geolocation
        deliveryMap = new google.maps.Map(document.getElementById('deliveryMap'), {
            center: defaultLocation,
            zoom: 13,
            mapTypeControl: true,
            streetViewControl: false
        });

        deliveryMap.addListener('click', function(event) {
            placeDeliveryMarker(event.latLng);
        });
    }
}

// Place pickup marker
function placePickupMarker(location) {
    if (pickupMarker) {
        pickupMarker.setPosition(location);
    } else {
        pickupMarker = new google.maps.Marker({
            position: location,
            map: pickupMap,
            draggable: true
        });

        pickupMarker.addListener('dragend', function(event) {
            pickupSelectedLocation = {
                lat: event.latLng.lat(),
                lng: event.latLng.lng()
            };
        });
    }

    pickupSelectedLocation = {
        lat: location.lat(),
        lng: location.lng()
    };
}

// Place delivery marker
function placeDeliveryMarker(location) {
    if (deliveryMarker) {
        deliveryMarker.setPosition(location);
    } else {
        deliveryMarker = new google.maps.Marker({
            position: location,
            map: deliveryMap,
            draggable: true
        });

        deliveryMarker.addListener('dragend', function(event) {
            deliverySelectedLocation = {
                lat: event.latLng.lat(),
                lng: event.latLng.lng()
            };
        });
    }

    deliverySelectedLocation = {
        lat: location.lat(),
        lng: location.lng()
    };
}

// Pickup map modal controls
document.getElementById('pickupLocationBtn').addEventListener('click', function() {
    document.getElementById('pickupMapModal').style.display = 'block';
    if (!pickupMap && mapsLoaded) {
        initPickupMap();
    } else if (!mapsLoaded) {
        console.log('Waiting for Google Maps to load...');
        const checkMaps = setInterval(() => {
            if (mapsLoaded) {
                clearInterval(checkMaps);
                initPickupMap();
            }
        }, 100);
    }
});

document.getElementById('pickupCloseMapBtn').addEventListener('click', function() {
    document.getElementById('pickupMapModal').style.display = 'none';
});

document.getElementById('pickupUseMyLocationBtn').addEventListener('click', function() {
    getPickupUserLocation();
});

document.getElementById('pickupConfirmLocationBtn').addEventListener('click', function() {
    if (pickupSelectedLocation) {
        document.getElementById('pickup_lat').value = pickupSelectedLocation.lat.toFixed(6);
        document.getElementById('pickup_lng').value = pickupSelectedLocation.lng.toFixed(6);
        document.getElementById('pickupMapModal').style.display = 'none';
    } else {
        alert('Please click on the map to select a location first.');
    }
});

// Delivery map modal controls
document.getElementById('deliveryLocationBtn').addEventListener('click', function() {
    document.getElementById('deliveryMapModal').style.display = 'block';
    if (!deliveryMap && mapsLoaded) {
        initDeliveryMap();
    } else if (!mapsLoaded) {
        console.log('Waiting for Google Maps to load...');
        const checkMaps = setInterval(() => {
            if (mapsLoaded) {
                clearInterval(checkMaps);
                initDeliveryMap();
            }
        }, 100);
    }
});

document.getElementById('deliveryCloseMapBtn').addEventListener('click', function() {
    document.getElementById('deliveryMapModal').style.display = 'none';
});

document.getElementById('deliveryUseMyLocationBtn').addEventListener('click', function() {
    getDeliveryUserLocation();
});

document.getElementById('deliveryConfirmLocationBtn').addEventListener('click', function() {
    if (deliverySelectedLocation) {
        document.getElementById('delivery_lat').value = deliverySelectedLocation.lat.toFixed(6);
        document.getElementById('delivery_lng').value = deliverySelectedLocation.lng.toFixed(6);
        document.getElementById('deliveryMapModal').style.display = 'none';
    } else {
        alert('Please click on the map to select a location first.');
    }
});

// Close modals when clicking outside
document.getElementById('pickupMapModal').addEventListener('click', function(event) {
    if (event.target === this) {
        this.style.display = 'none';
    }
});

document.getElementById('deliveryMapModal').addEventListener('click', function(event) {
    if (event.target === this) {
        this.style.display = 'none';
    }
});

// Fill pickup address from saved addresses
document.getElementById('pickupAddressSelect')?.addEventListener('change', function() {
    if (this.value) {
        const option = this.options[this.selectedIndex];
        document.getElementById('pickup_address').value = option.dataset.address || '';
        document.getElementById('pickup_lat').value = option.dataset.lat || '';
        document.getElementById('pickup_lng').value = option.dataset.lng || '';
        document.getElementById('pickup_contact_name').value = option.dataset.contact || '';
        document.getElementById('pickup_contact_phone').value = option.dataset.phone || '';
    }
});

// Fill delivery address from saved addresses
document.getElementById('deliveryAddressSelect')?.addEventListener('change', function() {
    if (this.value) {
        const option = this.options[this.selectedIndex];
        document.getElementById('delivery_address').value = option.dataset.address || '';
        document.getElementById('delivery_lat').value = option.dataset.lat || '';
        document.getElementById('delivery_lng').value = option.dataset.lng || '';
        document.getElementById('delivery_contact_name').value = option.dataset.contact || '';
        document.getElementById('delivery_contact_phone').value = option.dataset.phone || '';
    }
});

// Real-time validation functionality
const validationMessages = document.getElementById('validationMessages');

// Function to show flash-style validation message
function showValidationMessage(message, type = 'error') {
    // Clear existing messages
    validationMessages.innerHTML = '';

    // Create alert element
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.innerHTML = message;
    alert.style.marginBottom = '1rem';

    // Add to container
    validationMessages.appendChild(alert);

    // Scroll to top to show message
    validationMessages.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Function to clear validation messages
function clearValidationMessage() {
    validationMessages.innerHTML = '';
}

// Function to validate addresses
function validateAddresses() {
    const pickupAddress = document.getElementById('pickup_address').value.trim();
    const pickupLat = document.getElementById('pickup_lat').value;
    const pickupLng = document.getElementById('pickup_lng').value;

    const deliveryAddress = document.getElementById('delivery_address').value.trim();
    const deliveryLat = document.getElementById('delivery_lat').value;
    const deliveryLng = document.getElementById('delivery_lng').value;

    // Only validate if both addresses exist
    if (!pickupAddress || !deliveryAddress) {
        return null; // No error if pickup is empty
    }

    // Check if text addresses are the same
    if (pickupAddress.toLowerCase() === deliveryAddress.toLowerCase()) {
        return 'Pickup address and delivery address cannot be the same.';
    }

    // Check if coordinates are the same (if both have coordinates)
    if (pickupLat && pickupLng && deliveryLat && deliveryLng) {
        const pickupLatNum = parseFloat(pickupLat);
        const pickupLngNum = parseFloat(pickupLng);
        const deliveryLatNum = parseFloat(deliveryLat);
        const deliveryLngNum = parseFloat(deliveryLng);

        // Compare with tolerance of 0.0001 degrees (about 11 meters)
        if (Math.abs(pickupLatNum - deliveryLatNum) < 0.0001 &&
            Math.abs(pickupLngNum - deliveryLngNum) < 0.0001) {
            return 'Pickup location and delivery location cannot be the same.';
        }
    }

    return null; // No error
}

// Function to validate times
function validateTimes() {
    const scheduledPickupTime = document.getElementById('scheduled_pickup_time').value;
    const scheduledDeliveryTime = document.getElementById('scheduled_delivery_time').value;

    // Only validate if both times exist
    if (!scheduledPickupTime || !scheduledDeliveryTime) {
        return null; // No error if pickup time is empty
    }

    const pickupDate = new Date(scheduledPickupTime);
    const deliveryDate = new Date(scheduledDeliveryTime);

    if (deliveryDate <= pickupDate) {
        return 'Delivery time must be after pickup time.';
    }

    return null; // No error
}

// Real-time validation on address fields
const addressFields = [
    'pickup_address', 'pickup_lat', 'pickup_lng',
    'delivery_address', 'delivery_lat', 'delivery_lng'
];

addressFields.forEach(fieldId => {
    const field = document.getElementById(fieldId);
    if (field) {
        field.addEventListener('blur', function() {
            const error = validateAddresses();
            if (error) {
                showValidationMessage(error, 'warning');
            } else {
                clearValidationMessage();
            }
        });

        field.addEventListener('input', function() {
            // Clear message when user starts typing
            if (validationMessages.innerHTML) {
                const error = validateAddresses();
                if (!error) {
                    clearValidationMessage();
                }
            }
        });
    }
});

// Real-time validation on time fields
const timeFields = ['scheduled_pickup_time', 'scheduled_delivery_time'];

timeFields.forEach(fieldId => {
    const field = document.getElementById(fieldId);
    if (field) {
        field.addEventListener('change', function() {
            const error = validateTimes();
            if (error) {
                showValidationMessage(error, 'warning');
            } else {
                clearValidationMessage();
            }
        });
    }
});

// Also validate when address is selected from dropdown
document.getElementById('pickupAddressSelect')?.addEventListener('change', function() {
    setTimeout(() => {
        const error = validateAddresses();
        if (error) {
            showValidationMessage(error, 'warning');
        } else {
            clearValidationMessage();
        }
    }, 100);
});

document.getElementById('deliveryAddressSelect')?.addEventListener('change', function() {
    setTimeout(() => {
        const error = validateAddresses();
        if (error) {
            showValidationMessage(error, 'warning');
        } else {
            clearValidationMessage();
        }
    }, 100);
});

// Form validation before submission
document.getElementById('orderForm').addEventListener('submit', function(event) {
    const errors = [];

    // Run all validations
    const addressError = validateAddresses();
    const timeError = validateTimes();

    if (addressError) errors.push(addressError);
    if (timeError) errors.push(timeError);

    // Display errors and prevent submission
    if (errors.length > 0) {
        event.preventDefault();
        showValidationMessage(errors.join('<br>'), 'error');
        return false;
    }

    return true;
});
</script>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>