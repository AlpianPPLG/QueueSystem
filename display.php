<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Board - Q-Lite Pro</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { overflow: hidden; background: #0f172a; color: white; }
        .display-board { padding: 2rem; height: 100vh; box-sizing: border-box; }
        
        /* Animations */
        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes slideIn {
            0% { transform: translateX(20px); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }
        @keyframes pulse-border {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
            70% { box-shadow: 0 0 0 20px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }

        .animate-pop { animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .animate-slide { animation: slideIn 0.4s ease-out forwards; }
        
        .main-display {
            background: linear-gradient(145deg, #1e293b, #0f172a);
            border: 1px solid #334155;
            border-radius: 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }
        
        .main-display.active {
            animation: pulse-border 2s infinite;
            border-color: var(--primary);
        }

        .ticket-number {
            font-size: 12rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(to right, #60a5fa, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 1rem 0;
        }

        .counter-display {
            font-size: 3rem;
            color: #94a3b8;
            font-weight: 300;
        }

        .side-panel {
            background: #1e293b;
            border-radius: 16px;
            padding: 1.5rem;
            height: 100%;
            border: 1px solid #334155;
            display: flex;
            flex-direction: column;
        }

        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #334155;
            opacity: 0; /* For animation */
        }
        .list-item:last-child { border-bottom: none; }
        
        .badge-history {
            background: #334155;
            color: #94a3b8;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="display-board flex flex-col">
        <!-- Header -->
        <header class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center text-2xl">⚡</div>
                <div>
                    <h1 class="text-2xl font-bold m-0">Q-Lite Pro</h1>
                    <p class="text-gray-400 text-sm">Queue Management System</p>
                </div>
            </div>
            <div id="clock" class="text-3xl font-mono font-bold text-blue-400">00:00:00</div>
        </header>

        <div class="grid grid-cols-12 gap-8 flex-grow" style="height: calc(100vh - 140px);">
            <!-- Main Display (Left - 7 cols) -->
            <div class="col-span-7">
                <div id="main-card" class="main-display">
                    <div class="absolute top-0 left-0 w-full h-2 bg-blue-500"></div>
                    <h2 class="text-gray-400 text-2xl uppercase tracking-widest mb-4">Now Calling</h2>
                    <div id="main-ticket" class="ticket-number">---</div>
                    <div id="main-counter" class="counter-display">---</div>
                    <div class="mt-8">
                        <span class="badge badge-primary px-6 py-2 text-xl rounded-full">Please Proceed</span>
                    </div>
                </div>
            </div>

            <!-- Right Panel (5 cols) -->
            <div class="col-span-5 flex flex-col gap-6">
                <!-- Currently Serving -->
                <div class="side-panel flex-1">
                    <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span> Currently Serving
                    </h3>
                    <div id="serving-list" class="flex flex-col overflow-y-auto">
                        <!-- Items -->
                    </div>
                </div>

                <!-- History -->
                <div class="side-panel flex-1">
                    <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 bg-gray-500 rounded-full"></span> Recently Called
                    </h3>
                    <div id="history-list" class="flex flex-col overflow-y-auto">
                        <!-- Items -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Clock
        setInterval(() => {
            document.getElementById('clock').innerText = new Date().toLocaleTimeString('en-US', { hour12: false });
        }, 1000);

        // State
        let lastTimestamp = null;
        let lastAnnouncedTicket = null;
        let isSpeaking = false;

        // TTS Function
        function announce(ticket, counter) {
            if (!ticket || ticket === lastAnnouncedTicket) return;
            
            // Cancel current speech
            window.speechSynthesis.cancel();

            // Format text: "Number A 0 0 1, to Customer Service"
            // Split ticket number for better pronunciation: "A zero zero one"
            const spacedTicket = ticket.split('').join(' '); 
            const text = `Number ${spacedTicket}, please proceed to ${counter}`;
            
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.rate = 0.9;
            utterance.pitch = 1;
            utterance.lang = 'en-US'; // Can be changed to 'id-ID' if browser supports it

            window.speechSynthesis.speak(utterance);
            lastAnnouncedTicket = ticket;
        }

        // Long Polling
        async function poll() {
            try {
                const url = `api/long_poll.php?timestamp=${lastTimestamp || ''}`;
                const response = await fetch(url);
                const data = await response.json();

                if (data.success) {
                    lastTimestamp = data.timestamp;
                    if (data.data) updateDisplay(data.data);
                }
            } catch (e) {
                console.error("Polling error", e);
                await new Promise(r => setTimeout(r, 5000));
            } finally {
                poll();
            }
        }

        function updateDisplay(data) {
            const mainCard = document.getElementById('main-card');
            const mainTicket = document.getElementById('main-ticket');
            const mainCounter = document.getElementById('main-counter');
            const servingList = document.getElementById('serving-list');
            const historyList = document.getElementById('history-list');

            // Update Main
            if (data.latest) {
                // Only animate if changed
                if (mainTicket.innerText !== data.latest.queue_number_full) {
                    mainTicket.innerText = data.latest.queue_number_full;
                    mainCounter.innerText = data.latest.counter_name;
                    
                    // Trigger Animation
                    mainCard.classList.remove('active');
                    void mainCard.offsetWidth; // Trigger reflow
                    mainCard.classList.add('active');
                    
                    mainTicket.classList.remove('animate-pop');
                    void mainTicket.offsetWidth;
                    mainTicket.classList.add('animate-pop');

                    // Trigger TTS
                    announce(data.latest.queue_number_full, data.latest.counter_name);
                }
            } else {
                mainTicket.innerText = "---";
                mainCounter.innerText = "Waiting...";
                mainCard.classList.remove('active');
            }

            // Update Serving List
            renderList(servingList, data.serving);

            // Update History List
            renderList(historyList, data.history, true);
        }

        function renderList(container, items, isHistory = false) {
            container.innerHTML = '';
            if (!items || items.length === 0) {
                container.innerHTML = '<div class="text-gray-500 text-center py-4">Empty</div>';
                return;
            }

            items.forEach((item, index) => {
                const div = document.createElement('div');
                div.className = 'list-item animate-slide';
                div.style.animationDelay = `${index * 0.1}s`;
                
                if (isHistory) {
                    div.innerHTML = `
                        <span class="text-lg font-bold text-gray-400">${item.queue_number_full}</span>
                        <span class="badge-history">${item.counter_name}</span>
                    `;
                } else {
                    div.innerHTML = `
                        <span class="text-xl font-bold text-white">${item.queue_number_full}</span>
                        <span class="text-blue-400 font-medium">➜ ${item.counter_name}</span>
                    `;
                }
                container.appendChild(div);
            });
        }

        // Start
        // Need user interaction for TTS usually, but for display boards often set up with autoplay allowed
        poll();
    </script>
</body>
</html>
