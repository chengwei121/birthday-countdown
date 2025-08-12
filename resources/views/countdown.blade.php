<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthday Countdown</title>
    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #f8ffae 0%, #43c6ac 100%);
            text-align: center;
            padding: 0;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            z-index: 1;
        }
        .main-wrapper {
            max-width: 480px;
            margin: 0 auto;
            padding: 32px 8px 32px 8px;
            position: relative;
            z-index: 2;
        }
        .section-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 32px #0001, 0 1.5px 6px #43c6ac22;
            margin-bottom: 32px;
            padding: 28px 20px 24px 20px;
            position: relative;
            transition: box-shadow 0.3s;
        }
        .section-card:last-child { margin-bottom: 0; }
        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 18px;
            color: #43c6ac;
        }
        .section-header .icon {
            font-size: 1.5em;
            vertical-align: middle;
        }
        .cake-wrapper {
            margin: 0 auto 18px auto;
            max-width: 200px;
        }
        #countdown {
            font-size: 1.3rem;
            font-weight: 500;
            margin: 18px 0 0 0;
            color: #333;
        }
        .custom-message-list {
            text-align: left;
            max-width: 400px;
            margin: 0 auto;
        }
        .custom-message-list ul {
            list-style: none;
            padding: 0;
        }
        .custom-message-list li {
            margin-bottom: 8px;
            padding: 7px 12px;
            background: #f5faff;
            border-radius: 8px;
            font-size: 1rem;
        }
        .history-list {
            text-align: left;
            max-width: 400px;
            margin: 0 auto;
        }
        .history-list ul {
            list-style: none;
            padding: 0;
        }
        .history-list li {
            margin-bottom: 10px;
            padding: 7px 12px;
            background: #fffaf5;
            border-radius: 8px;
            font-size: 1rem;
        }
        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .form-row input[type="text"],
        .form-row input[type="date"],
        .form-row input[type="time"] {
            flex: 1 1 120px;
            padding: 7px 10px;
            border-radius: 7px;
            border: 1px solid #e0e0e0;
            font-size: 1rem;
        }
        .form-row button, button[type="submit"] {
            background: linear-gradient(90deg, #43c6ac 60%, #f8ffae 100%);
            color: #222;
            border: none;
            border-radius: 7px;
            padding: 7px 18px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .form-row button:hover, button[type="submit"]:hover {
            background: linear-gradient(90deg, #43c6ac 80%, #f8ffae 100%);
        }
        .clear-btn {
            background: #ffdddd;
            color: #a00;
            border: 1px solid #a00;
            margin-top: 10px;
        }
        @media (max-width: 600px) {
            .main-wrapper { max-width: 98vw; padding: 10px 2vw; }
            .section-card { padding: 16px 6vw; }
            .cake-wrapper { max-width: 98vw; }
        }
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #f8ffae 0%, #43c6ac 100%);
            text-align: center;
            padding: 50px;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            z-index: 1;
        }
        .balloon-bg {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            pointer-events: none; z-index: 0;
        }
        .container { position: relative; z-index: 2; }
        /* Balloon base style */
        .balloon {
            position: absolute;
            will-change: transform, opacity;
            z-index: 1;
            pointer-events: none;
            transition: opacity 0.7s cubic-bezier(.4,.01,.6,1), filter 0.7s cubic-bezier(.4,.01,.6,1);
            width: 1.5em;
            height: 3.2em;
            position: absolute;
            left: 0; top: 0;
            display: block;
            pointer-events: none;
            animation: balloon-swing 5.5s cubic-bezier(.4,.01,.6,1) infinite;
        }
        @keyframes balloon-swing {
            0%   { transform: rotate(-8deg); }
            10%  { transform: rotate(-4deg); }
            20%  { transform: rotate(0deg); }
            30%  { transform: rotate(4deg); }
            40%  { transform: rotate(8deg); }
            50%  { transform: rotate(4deg); }
            60%  { transform: rotate(0deg); }
            70%  { transform: rotate(-4deg); }
            80%  { transform: rotate(-8deg); }
            100% { transform: rotate(-8deg); }
        }
        .balloon-shape {
            width: 1.5em; height: 2em;
            background: radial-gradient(ellipse at 60% 30%, #fff8, transparent 60%), var(--balloon-color, #ff6f91);
            border-radius: 50% 50% 48% 52% / 60% 60% 40% 40%;
            box-shadow: 0 8px 24px #0002;
            position: absolute;
            top: 0; left: 0; right: 0; margin: 0 auto;
            display: block;
            transition: box-shadow 0.7s cubic-bezier(.4,.01,.6,1), background 0.7s cubic-bezier(.4,.01,.6,1);
            animation: balloon-head-bounce 2.8s cubic-bezier(.4,.01,.6,1) infinite;
        }
        @keyframes balloon-head-bounce {
            0%   { transform: scaleX(1) scaleY(1); }
            10%  { transform: scaleX(0.97) scaleY(1.03); }
            20%  { transform: scaleX(1.05) scaleY(0.97); }
            30%  { transform: scaleX(0.98) scaleY(1.02); }
            40%  { transform: scaleX(1.03) scaleY(0.99); }
            50%  { transform: scaleX(1.01) scaleY(1); }
            60%  { transform: scaleX(0.99) scaleY(1.01); }
            70%  { transform: scaleX(1.04) scaleY(0.97); }
            80%  { transform: scaleX(0.97) scaleY(1.03); }
            90%  { transform: scaleX(1.01) scaleY(0.99); }
            100% { transform: scaleX(1) scaleY(1); }
        }
        .balloon-reflection {
            position: absolute; left: 20%; top: 18%; width: 18%; height: 22%; background: #fff6; border-radius: 50%; filter: blur(1px); transition: opacity 0.7s cubic-bezier(.4,.01,.6,1); }
        .balloon-string {
            width: 24px;
            height: 44px;
            background: none;
            position: absolute;
            left: 50%;
            top: 2em;
            transform: translateX(-50%);
            z-index: 0;
            pointer-events: none;
        }
        .balloon-string svg {
            display: block;
            width: 24px;
            height: 44px;
        }
        .balloon-string svg path {
            stroke-dasharray: 70;
            stroke-dashoffset: 0;
            animation: string-wavy 6.5s cubic-bezier(.4,.01,.6,1) infinite alternate;
            transform-origin: 50% 0%;
        }
        @keyframes string-wavy {
            0% { stroke-dashoffset: 0; transform: rotate(-4deg) scaleX(1.01); }
            10% { stroke-dashoffset: 2; transform: rotate(3deg) scaleX(1.02); }
            20% { stroke-dashoffset: 4; transform: rotate(-2deg) scaleX(0.99); }
            30% { stroke-dashoffset: 6; transform: rotate(4deg) scaleX(1.01); }
            40% { stroke-dashoffset: 8; transform: rotate(-3deg) scaleX(0.98); }
            50% { stroke-dashoffset: 6; transform: rotate(3deg) scaleX(1.01); }
            60% { stroke-dashoffset: 4; transform: rotate(-2deg) scaleX(0.99); }
            70% { stroke-dashoffset: 2; transform: rotate(4deg) scaleX(1.02); }
            80% { stroke-dashoffset: 0; transform: rotate(-4deg) scaleX(1.01); }
            100% { stroke-dashoffset: 0; transform: rotate(-4deg) scaleX(1.01); }
        }
        .happy-birthday-overlay {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(255,255,255,0.97);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #43c6ac;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 2px 12px #43c6ac33;
            animation: pop-in 0.7s cubic-bezier(.4,.01,.6,1);
        }
        #loading-overlay {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(255,255,255,0.85);
            z-index: 9998;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #43c6ac;
            font-weight: 600;
            letter-spacing: 1px;
            backdrop-filter: blur(2px);
        }
        @keyframes pop-in {
            0% { opacity: 0; transform: scale(0.7); }
            80% { opacity: 1; transform: scale(1.08); }
            100% { opacity: 1; transform: scale(1); }
        }
        .happy-birthday-overlay .emoji {
            font-size: 4rem;
            margin-bottom: 18px;
            animation: bounce-emoji 1.2s infinite alternate;
        }
        @keyframes bounce-emoji {
            0% { transform: translateY(0); }
            100% { transform: translateY(-18px); }
        }
        /* ...existing styles... */
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="balloon-bg"></div>
    <div class="main-wrapper">
        @if(!($birthday && $birthday->name && $birthday->birthday_date))
        <div class="section-card">
            <div class="section-header"><span class="icon">📝</span>Set Birthday Details</div>
            <form method="POST" action="{{ route('set.birthday') }}" class="form-row" autocomplete="off">
                @csrf
                <input type="text" id="name" name="name" value="{{ old('name', $birthday?->name) }}" required autofocus placeholder="Friend's Name">
                <input type="date" id="birthday" name="birthday_date" value="{{ old('birthday_date', $birthday?->birthday_date) }}" required>
                <input type="time" id="birthday_time" name="birthday_time" value="{{ old('birthday_time', $birthday?->birthday_time) }}">
                <button type="submit">Save Birthday</button>
            </form>
        </div>
        @endif
        <div class="section-card">
            <div class="section-header"><span class="icon">🎂</span>Birthday Countdown</div>
            <div class="cake-wrapper">
                <svg width="180" height="180" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:block;margin:0 auto;">
                    <!-- Cake base -->
                    <ellipse cx="90" cy="140" rx="60" ry="25" fill="#ffb347"/>
                    <rect x="30" y="70" width="120" height="70" rx="35" fill="#ffb347"/>
                    <!-- Icing -->
                    <ellipse cx="90" cy="80" rx="60" ry="25" fill="#fff"/>
                    <path d="M30 80 Q40 100 60 80 Q80 60 100 80 Q120 100 150 80" fill="#fff"/>
                    <!-- Candle -->
                    <rect x="85" y="40" width="10" height="30" rx="5" fill="#43c6ac"/>
                    <!-- Flame -->
                    <g>
                        <ellipse id="flame" cx="90" cy="35" rx="7" ry="12" fill="#ffe066">
                            <animate attributeName="ry" values="12;16;12" dur="1s" repeatCount="indefinite"/>
                            <animate attributeName="opacity" values="1;0.7;1" dur="1s" repeatCount="indefinite"/>
                        </ellipse>
                    </g>
                    <!-- Sprinkles -->
                    <circle cx="60" cy="80" r="3" fill="#43c6ac"/>
                    <circle cx="120" cy="85" r="3" fill="#f76d6d"/>
                    <circle cx="90" cy="75" r="2.5" fill="#f8ffae"/>
                    <circle cx="105" cy="90" r="2.5" fill="#43c6ac"/>
                    <circle cx="75" cy="90" r="2.5" fill="#f76d6d"/>
                </svg>
            </div>
            <div id="countdown"></div>
            @if($birthday && $birthday->name && $birthday->birthday_date)
            <form method="POST" action="{{ route('clear.birthday') }}">
                @csrf
                <button type="submit" class="clear-btn">Clear All Data</button>
            </form>
            @endif
        </div>
        <div class="section-card">
            <div class="section-header"><span class="icon">💬</span>Send a Custom Birthday Message</div>
            <form method="POST" action="{{ route('update.custom_message') }}" class="form-row">
                @csrf
                <input type="text" id="custom_message" name="custom_message" value="" maxlength="20" placeholder="e.g. Wishing you all the best!">
                <button type="submit">Send Message</button>
            </form>
            @if(isset($messages) && count($messages) > 0)
            <div class="custom-message-list">
                <h4 style="margin:10px 0 6px 0; color:#43c6ac; font-size:1.1em;">Sent Messages:</h4>
                <ul>
                    @foreach($messages as $msg)
                    <li>
                        <span>{{ $msg->message }}</span>
                        <small style="color:#888;float:right;">{{ $msg->created_at->format('Y-m-d H:i') }}</small>
                    </li>
                    @endforeach
                </ul>
            </div>
            @else
            <div style="color:#888;">No messages sent yet.</div>
            @endif
        </div>
        <div class="section-card">
            <div class="section-header"><span class="icon">📜</span>Birthday History</div>
            <form method="POST" action="{{ route('add.wish') }}" class="form-row">
                @csrf
                <input type="text" id="wish" name="wish" maxlength="255" required placeholder="Add a wish for this birthday">
                <button type="submit">Save Wish</button>
            </form>
            @if(count($wishes) > 0)
            <div class="history-list">
                <ul>
                    @foreach($wishes as $wish)
                    <li>
                        <strong>{{ $wish->birthday_date }}</strong> -
                        {{ $wish->wish }}<br>
                        <small>{{ \Carbon\Carbon::parse($wish->birthday_date)->diffForHumans() }}</small>
                    </li>
                    @endforeach
                </ul>
            </div>
            @else
            <div style="color:#888;">No birthday wishes yet.</div>
            @endif
        </div>
    </div>
    <div id="loading-overlay">
        <div>Clearing data, please wait...</div>
    </div>
    <div id="happy-birthday-overlay" class="happy-birthday-overlay" style="display:none;">
        <div class="emoji">🎉🎈</div>
        <div id="happy-birthday-message"></div>
    </div>
    <div class="balloon-bg">
        <div class="balloon"><div class="ellipse"></div><div class="string"></div></div>
        <div class="balloon balloon2"><div class="ellipse"></div><div class="string"></div></div>
        <div class="balloon balloon3"><div class="ellipse"></div><div class="string"></div></div>
        <div class="balloon balloon4"><div class="ellipse"></div><div class="string"></div></div>
    </div>
    <script>
        // Balloon animation logic with wavy, dynamic, and depth effect
        document.addEventListener('DOMContentLoaded', function() {
            const colors = ['#ff6f91', '#6fc3ff', '#ffd36f', '#7fff6f', '#ffb347', '#b36fff', '#ff7f50'];
            const balloonBg = document.querySelector('.balloon-bg');
            function random(min, max) { return Math.random() * (max - min) + min; }
            function createBalloon() {
                const balloon = document.createElement('div');
                balloon.className = 'balloon';
                // Depth effect: closer balloons are bigger and move a bit faster, but overall slower for a more dreamy effect
                const depth = random(0.7, 1.2); // 1.2 = close, 0.7 = far (narrower range for less speed difference)
                balloon.style.fontSize = depth * random(1, 1.4) + 'em';
                balloon.style.left = random(0, 95) + 'vw';
                balloon.style.top = '110vh';
                balloon.style.opacity = random(0.7, 1);
                balloon.style.setProperty('--balloon-color', colors[Math.floor(random(0, colors.length))]);
                // Add random sway duration and delay for each balloon
                const swayDuration = random(4.5, 7.5);
                const swayDelay = random(0, 5);
                balloon.style.animationDuration = swayDuration + 's';
                balloon.style.animationDelay = swayDelay + 's';
                // Balloon shape
                const shape = document.createElement('div');
                shape.className = 'balloon-shape';
                // Reflection
                const reflection = document.createElement('div');
                reflection.className = 'balloon-reflection';
                shape.appendChild(reflection);
                // String (SVG)
                const string = document.createElement('div');
                string.className = 'balloon-string';
                string.innerHTML = `<svg viewBox="0 0 24 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0 Q10 14, 12 22 Q14 30, 12 44" stroke="#aaa" stroke-width="2" fill="none" stroke-linecap="round"/>
                </svg>`;
                // Randomize animation delay for string wiggle
                setTimeout(() => {
                    const path = string.querySelector('path');
                    if (path) path.style.animationDelay = (Math.random() * 2) + 's';
                }, 10);
                balloon.appendChild(shape);
                balloon.appendChild(string);
                balloonBg.appendChild(balloon);
                // Animate with wavy path (slower, more floaty)
                const duration = random(22, 36) * (1.15 - depth * 0.4); // overall slower, less speed difference
                const startLeft = parseFloat(balloon.style.left);
                const endLeft = startLeft - random(20, 40); // less horizontal travel
                const waveAmplitude = random(6, 18) * depth; // less extreme wiggle
                const waveFrequency = random(1.2, 2.2); // fewer, gentler waves
                let keyframes = [];
                for (let i = 0; i <= 100; i += 5) {
                    const progress = i / 100;
                    const y = -progress * 120; // vh
                    const x = (endLeft - startLeft) * progress + Math.sin(progress * Math.PI * waveFrequency) * waveAmplitude;
                    keyframes.push({
                        transform: `translateY(${y}vh) translateX(${x}vw)`
                    });
                }
                balloon.animate(keyframes, {
                    duration: duration * 1000,
                    easing: 'cubic-bezier(.4,.01,.6,1)',
                    fill: 'forwards'
                });
                setTimeout(() => { balloon.remove(); }, duration * 1000);
            }
// Use a global interval reference so we can stop it later
window._balloonInterval = setInterval(createBalloon, 800); // was 1200, now more frequent
for (let i = 0; i < 14; i++) setTimeout(createBalloon, i * 400); // was 7, now double the initial burst
        });
const countdownDiv = document.getElementById('countdown');
let interval;
const hasBirthday = @json($birthday && $birthday->name && $birthday->birthday_date);
const birthdayDate = "{{ $birthday->birthday_date ?? '' }}";
const birthdayTime = "{{ $birthday->birthday_time ?? '' }}";
const birthdayName = "{{ $birthday->name ?? '' }}";
const happyOverlay = document.getElementById('happy-birthday-overlay');
const happyMsg = document.getElementById('happy-birthday-message');
if (hasBirthday) {
    let celebrationShown = false;
    function startCountdown(birthdayDate, birthdayTime, name) {
        clearInterval(interval);
        function updateCountdown() {
            const now = new Date();
            // Combine date and time in ISO format (force local time)
            let dateString = birthdayDate;
            if (birthdayTime) {
                dateString += 'T' + birthdayTime;
            } else {
                dateString += 'T00:00';
            }
            // Parse as local time (avoid UTC issues)
            let parts = dateString.split('T');
            let dateParts = parts[0].split('-');
            let timeParts = (parts[1] || '00:00').split(':');
            let nextBirthday = new Date(
                Number(dateParts[0]),
                Number(dateParts[1]) - 1,
                Number(dateParts[2]),
                Number(timeParts[0]),
                Number(timeParts[1])
            );
            nextBirthday.setFullYear(now.getFullYear());
            if (nextBirthday < now) {
                nextBirthday.setFullYear(now.getFullYear() + 1);
            }
            const diff = nextBirthday - now;
            if (!celebrationShown && diff <= 1000) {
                countdownDiv.textContent = `Happy Birthday, ${name}!`;
                clearInterval(interval);
                celebrationShown = true;
                // Show overlay
                console.log('Celebration! Showing overlay.');
                if (happyOverlay && happyMsg) {
                    happyMsg.textContent = `Happy Birthday, ${name}!`;
                    happyOverlay.style.display = 'flex';
                    happyOverlay.style.zIndex = '10000';
                    // Stop balloon creation
                    if (window._balloonInterval) clearInterval(window._balloonInterval);
                    // Optionally, remove all balloons after a short delay
                    setTimeout(() => {
                        document.querySelectorAll('.balloon').forEach(b => b.remove());
                    }, 1200);
                    // Hide overlay after 10 seconds and reload page for new record
                    setTimeout(() => {
                        happyOverlay.style.display = 'none';
                        window.location.reload();
                    }, 10000);
                }
                return;
            }
            if (!celebrationShown) {
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const minutes = Math.floor((diff / (1000 * 60)) % 60);
                const seconds = Math.floor((diff / 1000) % 60);
                countdownDiv.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s until ${name}'s birthday!`;
            }
        }
        updateCountdown();
        interval = setInterval(updateCountdown, 1000);
    }
    startCountdown(birthdayDate, birthdayTime, birthdayName);
} else {
    countdownDiv.textContent = "Please enter your friend's name and birthday above.";
}
        // Confirmation and loading for clear button
        const clearForm = document.querySelector('form[action="{{ route('clear.birthday') }}"]');
        if (clearForm) {
            clearForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (confirm('Are you sure want to clear this birthday?')) {
                    document.getElementById('loading-overlay').style.display = 'flex';
                    document.querySelector('.main-wrapper').classList.add('blurred');
                    setTimeout(() => clearForm.submit(), 300);
                }
            });
        }
    </script>
</body>
</html>
