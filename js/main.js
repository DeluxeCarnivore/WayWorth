// single global to track special references if needed
window.destMarker = null;

// map setup 
const map = L.map("map", {
  center: [15.027693733143764, 120.69356340901884],
  zoom: 12,
  gestureHandling: true
});

L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
  attribution: "&copy; OpenStreetMap contributors"
}).addTo(map);

// bounds, sets the limit of the map to pampanga
const pampangaBounds = L.latLngBounds([14.73, 120.36], [15.27, 120.90]);
map.setMaxBounds(pampangaBounds);
map.on("drag", () => map.panInsideBounds(pampangaBounds, { animate: false }));

// ========== GLOBAL STATE ==========
let markers = [];          // single list for all markers/circles/waypoints
let marker = null;         // ref to "start" marker
let circle = null;         // ref to accuracy circle
let zoomed = false;
let routingControl = null;
let startLatLng = null;
let destLatLng = null;

// helper: track & add layers (markers, circles, polylines, etc.)
function addAppLayer(layer) {
  if (!layer) return;
  markers.push(layer);
  // if layer isn't already on map, add it
  if (!map.hasLayer(layer)) map.addLayer(layer);
}

// helper: remove a tracked layer and from array
function removeAppLayer(layer) {
  if (!layer) return;
  try { map.removeLayer(layer); } catch (e) { }
  markers = markers.filter(l => l !== layer);
}

// helper: remove all tracked layers
function clearAllAppLayers() {
  markers.forEach(l => {
    try { map.removeLayer(l); } catch (e) { }
  });
  markers = [];
  marker = null;
  circle = null;
  window.destMarker = null;
}

// geocoders / providers
const provider = new GeoSearch.OpenStreetMapProvider({
  params: {
    countrycodes: 'ph',
    viewbox: '120.36,15.27,120.90,14.73',
    bounded: 1,
    addressdetails: 1
  },
  searchUrl: 'http://192.168.1.69:8099/search'
});


// Provides autocomplete
const geocoder = L.Control.Geocoder.nominatim({
  serviceUrl: 'http://192.168.1.69:8099',
  geocodingQueryParams: {
    countrycodes: 'ph',
    viewbox: '120.36,15.27,120.90,14.73',
    bounded: 1
  }
});


// helper: suggestion box
function attachSuggestionContainer(input) {
  const parent = input.parentNode;
  const parentStyle = window.getComputedStyle(parent);
  if (parentStyle.position === 'static') parent.style.position = 'relative';

  const suggestions = document.createElement('div');
  suggestions.className = 'autocomplete-suggestions list-group position-absolute w-100';
  suggestions.style.top = (input.offsetTop + input.offsetHeight) + 'px';
  suggestions.style.zIndex = 9999;
  suggestions.style.maxHeight = '220px';
  suggestions.style.overflowY = 'auto';
  parent.appendChild(suggestions);
  return suggestions;
}

// AUTOCOMPLETE SETUP 
// Allowed cities
const allowedCities = ["Bacolor", "San Fernando"];

// Function to filter geocoder results
function filterToAllowedAreas(results) {
  return results.filter(r => {
    const addr = r.raw.address;
    const city =
      addr.city ||
      addr.town ||
      addr.municipality ||
      addr.village ||
      "";

    return allowedCities.some(name => city.includes(name));
  });
}

function setupAutocomplete(inputId, which) {
  const input = document.getElementById(inputId);
  const suggestions = attachSuggestionContainer(input);

  input.addEventListener('input', debounce(async () => {
    const q = input.value.trim();
    suggestions.innerHTML = '';
    if (q.length < 3) return;

    try {
      let results = await provider.search({ query: q });

      results = filterToAllowedAreas(results);
      results.slice(0, 6).forEach(r => {
        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'list-group-item list-group-item-action';
        item.style.textAlign = 'left';
        item.textContent = r.label;

        item.addEventListener('click', () => {
          input.value = r.label;
          suggestions.innerHTML = '';

          const lat = parseFloat(r.y);
          const lng = parseFloat(r.x);

          if (which === 'start') {
            // start selection
            startLatLng = [lat, lng];

            // remove previous start marker, if there are any, from tracked layers
            if (marker) removeAppLayer(marker);

            // create new start marker and track it
            marker = L.marker(startLatLng, { draggable: false });
            marker.bindPopup(`
              <div style="text-align:center;">
                <strong>Start Location</strong><br><br>
                <button id="deleteStart" class="btn btn-sm btn-danger">🗑️ Delete Start</button>
              </div>
            `);
            // on popup open attach delete handler 
            marker.on("popupopen", () => {
              const btn = document.getElementById("deleteStart");
              if (btn) {
                btn.onclick = () => {
                  removeAppLayer(marker);
                  marker = null;
                  startLatLng = null;
                  document.getElementById("start").value = "";
                  map.closePopup();
                };
              }
            });

            addAppLayer(marker);
            marker.openPopup();
            map.setView(startLatLng, 13);

          } else {
            // destination selection
            destLatLng = [lat, lng];

            // remove previous destMarker if exists
            if (window.destMarker) removeAppLayer(window.destMarker);

            // create and track destination marker
            window.destMarker = L.marker(destLatLng, { draggable: false });
            window.destMarker.bindPopup(`
              <div style="text-align:center;">
                <strong>Destination</strong><br><br>
                <button id="deleteDest" class="btn btn-sm btn-danger">🗑️ Delete Destination</button>
              </div>
            `);
            window.destMarker.on("popupopen", () => {
              const btn = document.getElementById("deleteDest");
              if (btn) {
                btn.onclick = () => {
                  removeAppLayer(window.destMarker);
                  window.destMarker = null;
                  destLatLng = null;
                  document.getElementById("destination").value = "";
                  map.closePopup();
                };
              }
            });

            addAppLayer(window.destMarker);
            window.destMarker.openPopup();
            map.setView(destLatLng, 13);
          }
        });

        suggestions.appendChild(item);
      });
    } catch (err) {
      console.error("Autocomplete provider error:", err);
    }
  }, 800));

  document.addEventListener('click', (e) => {
    if (!input.contains(e.target)) suggestions.innerHTML = '';
  });
}

setupAutocomplete('start', 'start');
setupAutocomplete('destination', 'dest');

// adds delay per word that is typed
function debounce(fn, delay) {
  let timer;
  return function (...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}


// ========== "Use My Location" ==========
document.getElementById('useLocation').addEventListener('click', () => {
  navigator.geolocation.getCurrentPosition(
    pos => {
      startLatLng = [pos.coords.latitude, pos.coords.longitude];

      // remove old marker/circle if present
      if (marker) removeAppLayer(marker);
      if (circle) removeAppLayer(circle);

      // create new marker & circle and track them
      marker = L.marker(startLatLng, { draggable: false });
      circle = L.circle(startLatLng, { radius: pos.coords.accuracy });

      marker.bindPopup(`
        <div style="text-align:center;">
          <strong>Current Location</strong><br><br>
          <button id="deleteMyLocation" class="btn btn-sm btn-danger">🗑️ Remove My Location</button>
        </div>
      `);

      marker.on("popupopen", () => {
        const btn = document.getElementById("deleteMyLocation");
        if (btn) {
          btn.onclick = () => {
            removeAppLayer(marker);
            removeAppLayer(circle);
            marker = null;
            circle = null;
            startLatLng = null;
            document.getElementById("start").value = "";
            map.closePopup();
          };
        }
      });

      addAppLayer(marker);
      addAppLayer(circle);

      document.getElementById('start').value =
        `${startLatLng[0].toFixed(4)}, ${startLatLng[1].toFixed(4)}`;

      map.setView(startLatLng, 14);
      marker.openPopup();
    },

    () => alert("Failed to get location.")
  );
});

// FORM SUBMIT -> ROUTING
var oldStartInput, oldDestInput, oldTranspo, km1, temp;
var startInp = document.getElementById('start');
var destInp = document.getElementById('destination');
var userLocBtn = document.getElementById('useLocation');
var isOld = false;

document.getElementById('fareForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  const startInput = document.getElementById('start').value.trim();
  const destInput = document.getElementById('destination').value.trim();
  const transport = document.getElementById('transportType').value;
  const discountType = document.getElementById('discountType').value;
  isOld = false;

  if (!startInput || !destInput) {
    alert("Please fill in both start and destination!");
    return;
  }

  const geocodeLabel = (label) => {
    return new Promise((resolve, reject) => {
      geocoder.geocode(label, (results) => {
        if (results && results.length > 0) resolve(results[0].center);
        else reject("Not found: " + label);
      });
    });
  };

  if (startInput != oldStartInput || destInput != oldDestInput) {
    oldStartInput = startInput;
    oldDestInput = destInput;
    oldTranspo = transport;

    try {
      const startCoords = startLatLng || await geocodeLabel(startInput);
      const destCoords = destLatLng || await geocodeLabel(destInput);

      // remove existing routing control cleanly
      if (routingControl) {
        try { routingControl.getPlan().setWaypoints([]); } catch (e) { }
        map.removeControl(routingControl);
        routingControl = null;
      }

      const router = L.Routing.osrmv1({ serviceUrl: 'http://192.168.1.69:8022/route/v1' });

      // --- Prevent Start/Destination deletion after routing ---
      if (marker) {
        marker.off("popupopen");          // Remove delete handler
        marker.bindPopup(`<strong>Start Location</strong>`); // Basic popup, no delete button
      }

      if (window.destMarker) {
        window.destMarker.off("popupopen");
        window.destMarker.bindPopup(`<strong>Destination</strong>`);
      }

      routingControl = L.Routing.control({
        waypoints: [L.latLng(startCoords), L.latLng(destCoords)],
        routeWhileDragging: true,
        show: true,
        router: router,

        // createMarker must track markers as well
        createMarker: function (i, wp, nWps) {
          // ---- START MARKER (index 0) ----
          if (i === 0) {
            const startMarker = L.marker(wp.latLng, { draggable: false });
            startMarker.bindPopup(`<strong>Start Location</strong>`);
            return startMarker;
          }

          // ---- DESTINATION MARKER (last index) ----
          if (i === nWps - 1) {
            const destMarker = L.marker(wp.latLng, { draggable: false });
            destMarker.bindPopup(`<strong>Destination</strong>`);
            return destMarker;
          }

          // ---- NORMAL WAYPOINT (with delete button) ----
          const wpMarker = L.marker(wp.latLng, { draggable: true });

          wpMarker.bindPopup(`
    <div style="text-align:center;">
      <strong>Waypoint ${i}</strong><br><br>
      <button id="deleteWp${i}" class="btn btn-sm btn-danger">🗑️ Delete This Waypoint</button>
    </div>
  `);

          wpMarker.on("popupopen", () => {
            const btn = document.getElementById(`deleteWp${i}`);
            if (btn) {
              btn.onclick = () => {
                const newWps = routingControl.getWaypoints();
                newWps.splice(i, 1);
                routingControl.setWaypoints(newWps.map(w => w.latLng));
                wpMarker.closePopup();
              };
            }
          });

          addAppLayer(wpMarker);
          return wpMarker;
        }

      }).addTo(map);

      // After route found: calculate fare + fit bounds
      routingControl.on('routesfound', function (e) {
        const route = e.routes[0];
        const km = route.summary.totalDistance / 1000;
        km1 = km;
        const fare = calculateFare(km, transport, discountType);

        //Prevents the user from entering new destinations without clearing all the routes
        startInp.readOnly = true;
        destInp.readOnly = true;
        userLocBtn.disabled = true;

        const resultBox = document.getElementById('result');
        resultBox.innerHTML = `
        <strong>Distance:</strong> ${km.toFixed(2)} km<br>
        <strong>Estimated Fare:</strong> ₱${fare.toFixed(2)}
      `;
        resultBox.classList.remove('d-none');

        // Fit map to route bounds
        const routeBounds = L.latLngBounds(route.coordinates.map(c => [c.lat, c.lng]));
        map.fitBounds(routeBounds.pad(0.1));

        if (transport === "jeep") {
          temp = "Jeepney";
        } else {
          temp = "Carmexx"
        }

        document.getElementById("fareTranspo").value = "₱" + fare + " (" + temp + ")";

        const formData = new FormData();
        formData.append("startDes", document.getElementById("start").value);
        formData.append("destination", document.getElementById("destination").value);
        formData.append("estFareNTranspo", document.getElementById("fareTranspo").value)

        if (!isOld) {
          isOld = true;
          fetch("submitHistory.php", {
            method: "POST",
            body: formData
          })
            .then(res => res.text())
            .then(data => console.log("History saved:", data))
            .catch(err => console.error("History error:", err));
        }

      });

    } catch (err) {
      alert("Could not calculate route: " + err);
      console.error(err);
    }
  } else if (transport != oldTranspo) {
    //Recalculates estimated Fare if the transportation type is changed
    const fare1 = calculateFare(km1, transport, discountType);

    const resultBox = document.getElementById('result');
    resultBox.innerHTML = `
        <strong>Distance:</strong> ${km1.toFixed(2)} km<br>
        <strong>Estimated Fare:</strong> ₱${fare1.toFixed(2)}
      `;
    resultBox.classList.remove('d-none');

    oldTranspo = transport;
  }

});


// fare formula the formula strictly follows the LTFRB fare guide
function calculateFare(km, type, discount) {

  if (type === "jeep") {
    if (discount === "Regular") {
      let baseFare = 13;

      // checks if km is less than 6km because the first 5km cost 13
      if (Math.round(km) < 6) {
        return baseFare;
      } else {
        totalFare = baseFare;
        for (i = 0; i < Math.round(km) - 5; i++) {
          totalFare += 2.25; //adds 2.25 pesos per 1km
        }
        return roundTo25(totalFare); // Rounds off 25 centavos and returns the value
      }
    } else if (discount === "Student/Senior/PWD") {
      let baseFare = 10.40;

      // checks if km is less than 6km because the first 5km cost 10.40
      if (Math.round(km) < 6) {
        return roundTo25(baseFare);
      } else {
        totalFare = baseFare;
        for (i = 0; i < Math.round(km) - 5; i++) {
          totalFare += 1.80; //adds 1.80 pesos per 1km
        }
        return roundTo25(totalFare); // Rounds off 25 centavos and returns the value
      }
    }
  } else if (type === "carmexx") {
    if (discount === "Regular") {
      let baseFare = 15;

      // checks if km is less than 6km because the first 5km cost 15 for carmexx
      if (Math.round(km) < 6) {
        return baseFare;
      } else {
        totalFare = baseFare;
        for (i = 0; i < Math.round(km) - 5; i++) {
          totalFare += 2.65; //adds 2.65 pesos per 1km
        }
        return roundTo25(totalFare); // Rounds off 25 centavos and returns the value
      }
    } else if (discount === "Student/Senior/PWD") {
      let baseFare = 12;

      // checks if km is less than 6km because the first 5km cost 12 for carmexx
      if (Math.round(km) < 6) {
        return baseFare;
      } else {
        totalFare = baseFare;
        for (i = 0; i < Math.round(km) - 5; i++) {
          totalFare += 2.12; //adds 2.12 pesos per 1km
        }
        return roundTo25(totalFare); // Rounds off 25 centavos and returns the value
      }

    }
  }

}


// ========== CLEAR / RESET ==========
function clearRoute() {
  isOld = false;
  startInp.readOnly = false;
  destInp.readOnly = false;
  userLocBtn.disabled = false;
  // 1) Clear routing control & internal plan
  if (routingControl) {
    try { routingControl.getPlan().setWaypoints([]); } catch (e) { }
    try { map.removeControl(routingControl); } catch (e) { }
    routingControl = null;
  }

  // 2) Remove any route polylines left by LRM (safety)
  map.eachLayer(layer => {
    // routing polyline in LRM is a plain Polyline; attempt to detect by route-like length
    if (layer instanceof L.Polyline && !(layer instanceof L.Polygon)) {
      const latlngs = layer.getLatLngs ? layer.getLatLngs() : [];
      if (latlngs && latlngs.length > 1) {
        try { map.removeLayer(layer); } catch (e) { }
      }
    }
  });

  // 3) Remove all tracked markers/circles/waypoints
  clearAllAppLayers();

  // 4) Reset saved coordinates and inputs/results
  startLatLng = null;
  destLatLng = null;
  document.getElementById('start').value = '';
  document.getElementById('destination').value = '';
  const resultBox = document.getElementById('result');
  if (resultBox) resultBox.classList.add('d-none');

  // 5) Reset view
  map.setView([15.07941, 120.61999], 12);
}

// attach clear button 
document.getElementById('clearRoute').addEventListener('click', clearRoute);

function roundTo25(value) {
  return Math.round(value * 4) / 4;
}

