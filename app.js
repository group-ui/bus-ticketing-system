const buses = [
    { id: 1, route: "04", from: "Mexico", to: "Megenagna", time: "07:30 AM", fare: 25 },
    { id: 2, route: "12", from: "Piassa", to: "Kaliti",    time: "08:15 AM", fare: 30 },
    { id: 3, route: "08", from: "Bole",   to: "CMC",       time: "09:00 AM", fare: 25 }
];
const $ = id => document.getElementById(id);
let bus = null, selected = new Set();

const now = new Date();
const today = new Date(now - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
$("travelDate").min = today;
$("travelDate").value = today;

function showBuses(list) {
    $("busList").innerHTML = list.length ? "" : "<p>No buses on this route.</p>";
    list.forEach(b => {
        const row = document.createElement("div");
        row.style.cssText = "display:flex;justify-content:space-between;align-items:center;margin-bottom:12px";
        row.innerHTML = `<div><strong>Route ${b.route}: ${b.from} -> ${b.to}</strong>
            <div class="bus-meta">Departure: ${b.time} | Fare: ${b.fare} ETB</div></div>
            <button class="btn" type="button">Select Seat</button>`;
        row.querySelector("button").onclick = () => {
            bus = b;
            loadSeats();
            $("seats").scrollIntoView({ behavior: "smooth" });
        };
        $("busList").appendChild(row);
    });
}

function updateTotal() {
    $("selectedSeatsText").textContent = [...selected].join(", ") || "None";
    $("totalFareText").textContent = (bus ? selected.size * bus.fare : 0) + " ETB";
}

async function loadSeats() {
    selected.clear();
    updateTotal();
    $("seatGrid").innerHTML = "";
    const date = $("travelDate").value;
    $("selectedBusInfo").textContent = `Route ${bus.route}: ${bus.from} -> ${bus.to} on ${date}`;
    try {
        const res = await fetch(`save_booking.php?bus_id=${bus.id}&date=${date}`);
        const data = await res.json();
        if (!res.ok) throw new Error(data.message);
        for (let n = 1; n <= 40; n++) {
            const seat = document.createElement("button");
            const taken = data.booked.includes(n);
            seat.type = "button";
            seat.textContent = n;
            seat.disabled = taken;
            seat.className = "seat " + (taken ? "booked" : "available");
            seat.onclick = () => {
                const on = !selected.has(n);
                on ? selected.add(n) : selected.delete(n);
                seat.className = "seat " + (on ? "selected" : "available");
                updateTotal();
            };
            $("seatGrid").appendChild(seat);
        }
    } catch (err) {
        $("seatGrid").textContent = "Could not load seats. Check save_booking.php and MySQL.";
    }
}

$("searchForm").onsubmit = e => {
    e.preventDefault();
    showBuses(buses.filter(b => b.from === $("origin").value && b.to === $("destination").value));
};
$("travelDate").onchange = () => bus && loadSeats();

$("bookingForm").onsubmit = async e => {
    e.preventDefault();
    const box = $("confirmationBox");
    if (!bus || !selected.size) { box.textContent = "Choose a bus and a seat first."; return; }
    try {
        const res = await fetch("save_booking.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                bus_id: bus.id, date: $("travelDate").value,
                name: $("passengerName").value, seats: [...selected]
            })
        });
        box.textContent = (await res.json()).message;
        if (res.ok) $("bookingForm").reset();
        loadSeats();
    } catch (err) {
        box.textContent = "Booking failed. Check save_booking.php.";
    }
};

// Simulated positions (no real GPS)
let step = 0;
function updateMap() {
    $("mapStatus").innerHTML = buses.map(b => {
        const pct = (step + b.id * 25) % 101;
        return `<p>Route ${b.route} (${b.from} -> ${b.to}): ${pct}%<br>
            <progress max="100" value="${pct}" style="width:100%"></progress></p>`;
    }).join("");
    step += 2;
}
showBuses(buses);
updateMap();
setInterval(updateMap, 2000);