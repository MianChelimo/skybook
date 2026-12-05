
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkyBook | Explore the World</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">

    <!-- Navigation -->
    <header class="bg-indigo-100 shadow-sm">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

            <a href="{{ url('/') }}"
               class="text-2xl font-extrabold text-blue-700">
                SkyBook<span class="text-orange-500">.</span>
            </a>

            <div class="flex items-center gap-5">

                <a href="{{ route('admin.login') }}"
                   class="rounded-lg bg-blue-900 px-5 py-2 font-semibold text-white transition hover:bg-blue-800">
                    Admin Login
                </a>

            </div>
        </nav>
    </header>

    <!-- Hero section and flight search -->
    <main>


        <section
                    id="skybook-hero"
                    class="skybook-parallax relative overflow-hidden text-white"
                    style="background-image: url('{{ asset('images/skybook-hero.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
                >
            
                <div class="skybook-plane" aria-hidden="true">
                    <img
                        src="{{ asset('images/skybook-plane.png') }}"
                        alt=""
                        class="block h-auto w-full"
                    >
                </div>

            <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-10 px-6 py-20 md:grid-cols-2 md:py-28">
                <div>
                    <p class="mb-4 font-extrabold uppercase tracking-[0.2em] text-sky-900">
                        Your journey starts here
                    </p>

                    <h1 class="text-4xl font-extrabold leading-tight md:text-6xl  text-sky-900">
                        The world is waiting for you.
                    </h1>

                    <p class="mt-6 max-w-lg font-semibold text-lg leading-8 text-white">
                        Discover destinations, compare flights and plan
                        your next adventure with SkyBook.
                    </p>
                </div>

                <!-- Flight search form -->
                <div class="rounded-2xl bg-white p-6 text-slate-900 shadow-2xl md:p-8">

                    <h2 class="text-2xl font-bold">
                        Find your flight
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Where would you like to go?
                    </p>

                    <form action="{{ route('flights.available') }}"
                          method="GET"
                          class="mt-6 space-y-5">

                        <div class="relative">
                                <label for="origin" class="mb-2 block text-sm font-semibold">
                                    From
                                </label>

                                <input
                                    id="origin"
                                    name="origin"
                                    type="text"
                                    value="{{ request('origin') }}"
                                    placeholder="e.g. Nairobi"
                                    autocomplete="off"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                >

                                <div id="origin-suggestions"
                                    class="absolute z-50 mt-1 hidden w-full rounded-lg border border-slate-200 bg-white shadow-lg">
                                </div>
                            </div>
                            <div class="relative">
                            <label for="destination" class="mb-2 block text-sm font-semibold">
                                To
                            </label>

                            <input
                                id="destination"
                                name="destination"
                                type="text"
                                value="{{ request('destination') }}"
                                placeholder="e.g. Mombasa"
                                autocomplete="off"
                                required
                                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                            >

                            <div id="destination-suggestions"
                                class="absolute z-50 mt-1 hidden w-full rounded-lg border border-slate-200 bg-white shadow-lg">
                            </div>
                        
                            <!-- Departure calendar -->
                            <div id="departure-calendar" class="hidden">
                                <label class="mb-2 block text-sm font-semibold">
                                    Select Departure Date
                                </label>

                                <input
                                    type="hidden"
                                    name="departure_date"
                                    id="departure_date"
                                    required
                                >

                                <div id="calendar-container"
                                    class="rounded-xl border border-slate-200 bg-white p-4">
                                </div>
                                <!-- Available departure times -->
                        <div id="departure-times" class="mt-4 hidden">
                            <h3 class="mb-3 font-semibold text-slate-800">
                                Select Departure Time
                            </h3>

                            <div id="departure-times-container"
                                class="flex flex-wrap gap-3">
                            </div>
                        </div>

                        <input
                            type="hidden"
                            name="departure_time"
                            id="departure_time"
                        >
                            </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-orange-500 px-6 py-4 font-bold text-white transition hover:bg-orange-600"
                        >
                            Select Flight
                        </button>

                    
                </div>

            </div>
        </section>

        <!-- Features -->
        <section class="mx-auto max-w-7xl px-6 py-16 bg-indigo-200 md:py-24">

            <h2 class="text-3xl font-bold">
                Why fly with SkyBook?
            </h2>

            <div class="mt-8 grid gap-6 md:grid-cols-3">

                <article class="rounded-xl border border-slate-200 bg-purple-300 p-6">
                    <div class="text-3xl">✈️</div>

                    <h3 class="mt-4 text-lg font-bold">
                        Explore destinations
                    </h3>

                    <p class="mt-2 text-slate-600">
                        Discover flights to places around the world.
                    </p>
                </article>

                <article class="rounded-xl border border-slate-200 bg-green-300 p-6">
                    <div class="text-3xl">💳</div>

                    <h3 class="mt-4 text-lg font-bold">
                        Compare prices
                    </h3>

                    <p class="mt-2 text-slate-600">
                        Review flight options before choosing your journey.
                    </p>
                </article>

                <article class="rounded-xl border border-slate-200 bg-blue-300 p-6">
                    <div class="text-3xl">🎫</div>

                    <h3 class="mt-4 text-lg font-bold">
                        Manage bookings
                    </h3>

                    <p class="mt-2 text-slate-600">
                        Keep your trip details and booking information together.
                    </p>
                </article>

            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 px-6 py-8 text-center text-sm text-slate-400">
        © {{ date('Y') }} SkyBook. Your journey starts here.
    </footer>

<script>
document.addEventListener('DOMContentLoaded', function () {

    function setupAutocomplete(field) {

        const input = document.getElementById(field);
        const dropdown = document.getElementById(field + '-suggestions');

        let timeout;

        input.addEventListener('input', function () {

            clearTimeout(timeout);

            const search = input.value.trim();

            dropdown.innerHTML = '';
            dropdown.classList.add('hidden');

            if (search.length < 1) return;

            timeout = setTimeout(async function () {

                try {
                    const params = new URLSearchParams({
                        field: field,
                        search: search,
                        origin: document.getElementById('origin').value,
                        destination: document.getElementById('destination').value
                    });

                    const response = await fetch(
                        `{{ route('flights.cities') }}?${params}`
                    );

                    const cities = await response.json();

                    dropdown.innerHTML = '';

                    if (cities.length === 0) {
                        dropdown.innerHTML = `
                            <div class="px-4 py-3 text-sm text-slate-500">
                                No available cities found
                            </div>
                        `;
                    } else {

                        cities.forEach(function (city) {

                            const option = document.createElement('button');

                            option.type = 'button';
                            option.textContent = city;

                            option.className =
                                'block w-full px-4 py-3 text-left text-sm hover:bg-blue-50';

                            option.addEventListener('click', function () {

                                input.value = city;
                                input.dispatchEvent(new Event('change', { bubbles: true }));

                                dropdown.classList.add('hidden');
                                dropdown.innerHTML = '';

                            });

                            dropdown.appendChild(option);
                        });
                    }

                    dropdown.classList.remove('hidden');

                } catch (error) {
                    console.error('Autocomplete error:', error);
                }

            }, 250);
        });

        document.addEventListener('click', function (event) {

            if (!input.contains(event.target) &&
                !dropdown.contains(event.target)) {

                dropdown.classList.add('hidden');
            }
        });
    }

    setupAutocomplete('origin');
    setupAutocomplete('destination');

    // Departure calendar elements
const originInput = document.getElementById('origin');
const destinationInput = document.getElementById('destination');

const calendarSection = document.getElementById('departure-calendar');
const calendarContainer = document.getElementById('calendar-container');
const departureDate = document.getElementById('departure_date');
const departureTimes = document.getElementById('departure-times');
const departureTimesContainer = document.getElementById('departure-times-container');
const departureTime = document.getElementById('departure_time');

let currentMonth = new Date();
let availableDates = {};

// Open calendar when both cities are selected
async function loadCalendar() {

    const origin = originInput.value.trim();
    const destination = destinationInput.value.trim();

    if (!origin || !destination) {
        calendarSection.classList.add('hidden');
        return;
    }

    if (origin.toLowerCase() === destination.toLowerCase()) {
        calendarSection.classList.add('hidden');
        return;
    }

    calendarSection.classList.remove('hidden');

    await fetchCalendar();
}

async function fetchCalendar() {

    const month = currentMonth.getFullYear() + '-' +
        String(currentMonth.getMonth() + 1).padStart(2, '0');

    const params = new URLSearchParams({
        origin: originInput.value.trim(),
        destination: destinationInput.value.trim(),
        month: month
    });

    try {
        const response = await fetch(
            `{{ route('flights.departure-calendar') }}?${params}`
        );

        if (!response.ok) {
            throw new Error('Could not retrieve calendar availability.');
        }

        availableDates = await response.json();

        renderCalendar();

    } catch (error) {
        console.error(error);
        calendarContainer.textContent =
            'Unable to load flight availability. Please try again.';
    }
}

// Draw calendar
function renderCalendar() {

    const year = currentMonth.getFullYear();
    const month = currentMonth.getMonth();

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    let html = `
        <div class="mb-4 flex items-center justify-between">
            <button type="button" id="previous-month"
                class="rounded-lg px-3 py-2 hover:bg-slate-100">
                ←
            </button>

            <h3 class="font-bold">
                ${currentMonth.toLocaleString('en', {
                    month: 'long',
                    year: 'numeric'
                })}
            </h3>

            <button type="button" id="next-month"
                class="rounded-lg px-3 py-2 hover:bg-slate-100">
                →
            </button>
        </div>

        <div class="grid grid-cols-7 gap-2 text-center text-sm font-semibold text-slate-500">
            <div>Sun</div><div>Mon</div><div>Tue</div>
            <div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>

        <div class="mt-2 grid grid-cols-7 gap-2">
    `;

    for (let i = 0; i < firstDay; i++) {
        html += '<div></div>';
    }

    for (let day = 1; day <= daysInMonth; day++) {

        const date = new Date(year, month, day);
        const dateString =
            `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

        const isPast = date < today;
        const hasFlights = availableDates.hasOwnProperty(dateString);

        let classes = 'rounded-lg py-3 text-sm font-semibold ';

        if (isPast) {
            classes += 'bg-slate-200 text-slate-400 cursor-not-allowed';
        } else if (hasFlights) {
            classes += 'bg-green-600 text-white hover:bg-green-700 cursor-pointer';
        } else {
            classes += 'bg-red-100 text-red-600 cursor-not-allowed';
        }

        const disabled = isPast || !hasFlights;

        html += `
            <button type="button"
                class="${classes}"
                data-date="${dateString}"
                ${disabled ? 'disabled' : ''}>
                ${day}
            </button>
        `;
    }

    html += '</div>';

    calendarContainer.innerHTML = html;

    document.getElementById('previous-month').onclick = function () {
        currentMonth.setMonth(currentMonth.getMonth() - 1);
        fetchCalendar();
    };

    document.getElementById('next-month').onclick = function () {
        currentMonth.setMonth(currentMonth.getMonth() + 1);
        fetchCalendar();
    };

    calendarContainer.querySelectorAll('[data-date]').forEach(button => {

    button.addEventListener('click', function () {

        const selectedDate = this.dataset.date;

        departureDate.value = selectedDate;
        departureTime.value = '';

        calendarContainer.querySelectorAll('[data-date]').forEach(day => {
            day.classList.remove('ring-2', 'ring-blue-900');
        });

        this.classList.add('ring-2', 'ring-blue-900');

        const times = availableDates[selectedDate] || [];

        departureTimesContainer.innerHTML = '';

        if (times.length === 0) {
            departureTimesContainer.textContent =
                'No departure times available for this date.';
            departureTimes.classList.remove('hidden');
            return;
        }

        times.forEach(function (time) {

            const button = document.createElement('button');

            button.type = 'button';
            button.textContent = time;

            button.className =
                'rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:border-green-600 hover:bg-green-50';

            button.addEventListener('click', function () {

                departureTime.value = time;

                departureTimesContainer.querySelectorAll('button').forEach(item => {
                    item.classList.remove('border-green-600', 'bg-green-100');
                });

                button.classList.add('border-green-600', 'bg-green-100');

            });

            departureTimesContainer.appendChild(button);

        });

        departureTimes.classList.remove('hidden');

    });


    });
}

// Watch city selection
originInput.addEventListener('change', loadCalendar);
destinationInput.addEventListener('change', loadCalendar);

});
</script>



</body>
</html>


