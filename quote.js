let map, directionsService, directionsRenderer, autocompletePickup, autocompleteDropoff;

function initMap() {
  // Initialize the map
  map = new google.maps.Map(document.getElementById("map"), {
    center: { lat: 25.276987, lng: 55.296249 }, // amman as default center
    zoom: 10,
  });

  // Directions Service
  directionsService = new google.maps.DirectionsService();
  directionsRenderer = new google.maps.DirectionsRenderer();
  directionsRenderer.setMap(map);

  // Autocomplete inputs
  autocompletePickup = new google.maps.places.Autocomplete(document.getElementById("pickup"));
  autocompleteDropoff = new google.maps.places.Autocomplete(document.getElementById("dropoff"));

  // Event listeners
  document.getElementById("calculate").addEventListener("click", calculateRoute);
  document.getElementById("current-location").addEventListener("click", setCurrentLocation);
}

// Calculate route and cost
function calculateRoute() {
  const pickup = document.getElementById("pickup").value;
  const dropoff = document.getElementById("dropoff").value;

  if (!pickup || !dropoff) {
    alert("Please enter both Pick-up and Drop-off locations.");
    return;
  }

  const request = {
    origin: pickup,
    destination: dropoff,
    travelMode: google.maps.TravelMode.DRIVING,
  };

  directionsService.route(request, (result, status) => {
    if (status === google.maps.DirectionsStatus.OK) {
      directionsRenderer.setDirections(result);

      const distanceText = result.routes[0].legs[0].distance.text;
      const durationText = result.routes[0].legs[0].duration.text;

      document.getElementById("distance").textContent = distanceText;
      document.getElementById("duration").textContent = durationText;

      // Calculate cost (example: 0.5 JOD per km)
      const distanceKm = result.routes[0].legs[0].distance.value / 1000;
      const estimatedCost = (distanceKm * 0.5).toFixed(2);
      document.getElementById("cost").textContent = estimatedCost + " JOD";
    } else {
      alert("Could not calculate route. Please check your inputs.");
    }
  });
}

// Get current location and fill pickup
function setCurrentLocation() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition((position) => {
      const latLng = {
        lat: position.coords.latitude,
        lng: position.coords.longitude,
      };

      const geocoder = new google.maps.Geocoder();
      geocoder.geocode({ location: latLng }, (results, status) => {
        if (status === "OK" && results[0]) {
          document.getElementById("pickup").value = results[0].formatted_address;
          map.setCenter(latLng);
        } else {
          alert("Unable to fetch current location address.");
        }
      });
    });
  } else {
    alert("Geolocation is not supported by this browser.");
  }
}
