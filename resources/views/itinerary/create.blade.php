<!DOCTYPE html>
<html>
<head>
    <title>Create Professional Itinerary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .remove-day, .remove-hotel { color: #dc3545; cursor: pointer; font-size: 0.9rem; font-weight: bold; }
        .day-box, .hotel-box { border: 1px solid #dee2e6; padding: 20px; margin-bottom: 25px; border-radius: 8px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .section-title { border-left: 5px solid #FFB300; padding-left: 15px; margin-bottom: 25px; font-weight: bold; color: #333; text-transform: uppercase; }
        .btn-primary { background-color: #333; border: none; }
        .btn-primary:hover { background-color: #000; }
        .btn-warning { background-color: #FFB300; border: none; color: #fff; }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="card shadow-sm p-4">
        <h1 class="mb-4">Create Professional Itinerary</h1>

        <form action="{{ url('/admin/itinerary/store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h2 class="section-title">General Information</h2>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Brand Name</label>
                    <input type="text" name="brand_name" class="form-control" placeholder="e.g. Adventure Travels" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client Name</label>
                    <input type="text" name="client_name" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">PAX (Passengers)</label>
                    <input type="text" name="pax" class="form-control" placeholder="e.g. 02 Adults" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Currency</label>
                    <select name="currency" class="form-select">
                        <option value="INR">INR (₹)</option>
                        <option value="USD">USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                    </select>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Total Pricing (Package Cost)</label>
                    <input type="number" name="pricing" class="form-control" placeholder="e.g. 55000" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Main Transportation Mode</label>
                    <input type="text" name="transportation" class="form-control" placeholder="e.g. Private SUV (Innova/Xylo)" required>
                </div>
            </div>

            <h2 class="section-title">Accommodations</h2>
            <div id="hotels-container"></div>
            <button type="button" class="btn btn-warning mb-4" onclick="addHotel()">+ Add Hotel Stay</button>

            <h2 class="section-title">Day Wise Schedule & Transport</h2>
            <div id="days-container"></div>
            <button type="button" class="btn btn-primary mb-4" onclick="addDay()">+ Add Trip Day</button>

            <h2 class="section-title">Inclusions & Exclusions</h2>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Inclusions (Bullet points)</label>
                    <textarea name="inclusions" class="form-control" rows="5" placeholder="• 3 Star Accommodation&#10;• Daily Breakfast"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Exclusions (Bullet points)</label>
                    <textarea name="exclusions" class="form-control" rows="5" placeholder="• Airfare / Train fare&#10;• Personal Expenses"></textarea>
                </div>
            </div>

            <h2 class="section-title">Policies & Terms</h2>
            <div class="mb-3">
                <label class="form-label">Cancellation Policy</label>
                <textarea name="cancellation_policy" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Additional Expenses (Indicative)</label>
                <textarea name="additional_expenses" class="form-control" rows="2"></textarea>
            </div>

            <div class="mt-4 p-4 border-top text-center">
                <button type="submit" class="btn btn-success btn-lg px-5">Generate Professional PDF Itinerary</button>
            </div>
        </form>
    </div>
</div>

<script>
let dayIndex = 0;
let hotelIndex = 0;

function addHotel() {
    const container = document.getElementById('hotels-container');
    const box = document.createElement('div');
    box.classList.add('hotel-box');
    box.innerHTML = `
        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
            <h6 class="text-primary">Hotel Stay #${hotelIndex + 1}</h6>
            <span class="remove-hotel" onclick="this.parentElement.parentElement.remove()">[Remove Stay]</span>
        </div>
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Night Number</label>
                <input type="text" name="hotels[${hotelIndex}][night_order]" class="form-control" placeholder="e.g. 1st & 2nd" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Destination (City)</label>
                <input type="text" name="hotels[${hotelIndex}][destination]" class="form-control" placeholder="e.g. Gangtok" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Hotel Name</label>
                <input type="text" name="hotels[${hotelIndex}][name]" class="form-control" required>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <label class="form-label">Meal Plan</label>
                <input type="text" name="hotels[${hotelIndex}][meal_plan]" class="form-control" placeholder="e.g. Breakfast Included">
            </div>
            <div class="col-md-4">
                <label class="form-label">Room Type/Count</label>
                <input type="text" name="hotels[${hotelIndex}][rooms]" class="form-control" placeholder="e.g. 1 Super Deluxe Room">
            </div>
            <div class="col-md-4">
                <label class="form-label">Hotel Image</label>
                <input type="file" name="hotels[${hotelIndex}][image]" class="form-control">
            </div>
        </div>
    `;
    container.appendChild(box);
    hotelIndex++;
}

function addDay() {
    const container = document.getElementById('days-container');
    const dayBox = document.createElement('div');
    dayBox.classList.add('day-box');
    dayBox.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h5 class="mb-0">Day <span class="day-number">${dayIndex + 1}</span></h5>
            <span class="remove-day" onclick="removeDay(this)">[Remove Day]</span>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Date Header</label>
                <input type="text" name="days[${dayIndex}][date]" class="form-control" placeholder="e.g. Sun, 15 Mar" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Service (Table)</label>
                <input type="text" name="days[${dayIndex}][service]" class="form-control" placeholder="e.g. Arrival / Sightseeing">
            </div>
            <div class="col-md-4">
                <label class="form-label">Vehicle Type (Table)</label>
                <input type="text" name="days[${dayIndex}][vehicle_type]" class="form-control" placeholder="e.g. Private SUV">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Destination Heading</label>
            <input type="text" name="days[${dayIndex}][destination_title]" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Activity Description</label>
            <textarea name="days[${dayIndex}][description]" class="form-control" rows="4" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Day Photos</label>
            <input type="file" name="days[${dayIndex}][photos][]" class="form-control" multiple>
        </div>
    `;
    container.appendChild(dayBox);
    dayIndex++;
}

function removeDay(el) {
    el.closest('.day-box').remove();
    updateDayNumbers();
}

function updateDayNumbers() {
    const days = document.querySelectorAll('.day-box');
    days.forEach((day, i) => {
        day.querySelector('.day-number').textContent = i + 1;
        day.querySelectorAll('input, textarea').forEach(input => {
            if(input.name.includes('days[')) {
                input.name = input.name.replace(/days\[\d+\]/, `days[${i}]`);
            }
        });
    });
}
</script>
</body>
</html>