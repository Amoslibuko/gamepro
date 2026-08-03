

// match countdown and opponent

document.addEventListener("DOMContentLoaded", () => {
    const matchHeader = document.getElementById("match");
    const inputCarrier = document.querySelector(".hidden-inputs-carrier");
    const saveBtn = document.getElementById("save-btn");
    const oppInput = document.getElementById("opponent-input");
    const timeInput = document.getElementById("match-time-input");
    const timerDisplay = document.getElementById("countdown-timer");
    const opponentDisplay = document.getElementById("opponent-display");
    
    let timerInterval = null;
    let targetMatchDate = null;

    // Toggle management drawer overlay
    matchHeader.addEventListener("click", () => {
        inputCarrier.style.display = inputCarrier.style.display === "none" ? "block" : "none";
    });

    // Async Fetch from MySQL via nextmatch.php
    async function loadFixtureData() {
        try {
            const response = await fetch('nextmatch.php');
            const result = await response.json();
            
            if (result.success && result.data) {
                const fixture = result.data;
                opponentDisplay.textContent = fixture.opponent_name;
                oppInput.value = fixture.opponent_name;
                
                if (fixture.match_datetime) {
                    // Convert SQL Datetime format to local ISO value
                    const formattedDate = fixture.match_datetime.replace(" ", "T").substring(0, 16);
                    timeInput.value = formattedDate;
                    targetMatchDate = new Date(fixture.match_datetime).getTime();
                    startCountdownEngine();
                }
            }
        } catch (error) {
            console.error("Error loading fixture profile data:", error);
        }
    }

    // Save interface fields to storage before initialization runs
    saveBtn.addEventListener("click", async () => {
        const opponent = oppInput.value.trim();
        const matchTime = timeInput.value;

        if (!opponent || !matchTime) {
            alert("Please complete all fixture setup parameters before saving.");
            return;
        }

        try {
            const response = await fetch('nextmatch.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ opponent: opponent, match_time: matchTime })
            });
            const status = await response.json();
            
            if (status.success) {
                inputCarrier.style.display = "none";
                await loadFixtureData(); // Core reload and refresh
            } else {
                alert("Storage write failure: " + status.message);
            }
        } catch (error) {
            console.error("Transmission fault updating database record:", error);
        }
    });

    // Real-Time High Precision Counter Updates
    function startCountdownEngine() {
        if (timerInterval) clearInterval(timerInterval);

        function updateClock() {
            const now = new Date().getTime();
            const distance = targetMatchDate - now;

            if (distance < 0) {
                timerDisplay.textContent = "0d 0h 0m 0s";
                timerDisplay.style.background = "#ef4444";
                clearInterval(timerInterval);
                return;
            }

            timerDisplay.style.background = "#2563eb"; // Standard blue focus dynamic state
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            timerDisplay.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;
        }

        updateClock();
        timerInterval = setInterval(updateClock, 1000);
    }

    // Execution entry baseline
    loadFixtureData();
});









//tactic
// =========================================================================
// ADD THIS BLOCK INTO YOUR EXISTING SCRIPT.JS FILE
// =========================================================================

document.addEventListener("DOMContentLoaded", () => {
    // Standard Static Application Array Configuration Library
    const DRILL_LIBRARY = [
        "Fast Break Wave Transitions", "3-2-1 Sliding Contact Drill", 
        "Wing Attack Angle Optimization", "7-on-6 Empty Goal Rotations",
        "9-Meter Free Throw Sets", "Goalkeeper Reflex & Wall Sync",
        "Pivot Shielding & Screen Blocks", "High-Intensity Counter Press"
    ];

    // Initial Dashboard Triggers
    if (document.getElementById("hcDrillLibraryWrapper")) populateDrillChecklist();
    if (document.getElementById("hcSquadReadinessContainer")) fetchRosterData();
    if (document.getElementById("hcTrainingTableBody")) fetchTrainingLogs();

    // Attach Event Listeners Safely if elements exist on page layout
    document.getElementById("hcSaveTacticsBtn")?.addEventListener("click", saveTacticsForm);
    document.getElementById("hcSubmitPlayerBtn")?.addEventListener("click", registerCampPlayer);
    document.getElementById("hcSaveTrainingBtn")?.addEventListener("click", saveWorkoutLog);

    /**
     * 1. TACTICAL PREPARATION CONTROLLER
     */
    async function saveTacticsForm() {
        const payload = {
            action: "save_tactics",
            opponent_weakness: document.getElementById("hcOpponentWeakness").value,
            exploit_strategy: document.getElementById("hcExploitStrategy").value,
            last_match_weakness: document.getElementById("hcLastMatchWeakness").value,
            team_correction: document.getElementById("hcTeamCorrection").value,
            match_formation: document.getElementById("hcMatchFormation").value,
            match_strategy: document.getElementById("hcMatchStrategy").value
        };

        const result = await sendTacticalServerRequest(payload);
        if (result.success) alert("Tactical operational plans updated successfully!");
    }

    /**
     * 2. SQUAD CAMP ROSTER CONTROLLER
     */
    
    async function registerCampPlayer() {
        const nameInput = document.getElementById("hcNewPlayerName");
        const statusSelect = document.getElementById("hcNewPlayerStatus");

        if (!nameInput.value.trim()) return alert("Please provide a valid player identifier name.");

        const payload = {
            action: "add_player",
            player_name: nameInput.value.trim(),
            status: statusSelect.value
        };

        const result = await sendTacticalServerRequest(payload);
        if (result.success) {
            nameInput.value = "";
            fetchRosterData();
        }
    }

    async function fetchRosterData() {
        const result = await sendTacticalServerRequest({ action: "get_roster" });
        if (result.success && result.data) {
            renderSquadCards(result.data);
        }
    }
    window.deleteCampPlayer = async function(id) { 

    alert("Deleting player ID = " + id);

    if (!confirm("Delete this player?")) {
        return;
    }

    const result = await sendTacticalServerRequest({
        action: "delete_player",
        id: id
    });
    alert(JSON.stringify(result));

    console.log(result);

    if (result.success) {
        fetchRosterData();
    } else {
        alert("Unable to delete player.");
    }
}
   

    function renderSquadCards(players) {
        const container = document.getElementById("hcSquadReadinessContainer");
        if (!container) return;
        container.innerHTML = "";

        let counts = { ready: 0, unfit: 0, injured: 0 };

        players.forEach(player => {
            counts[player.status]++;
            let badgeText = player.status === 'ready' ? 'Fit' : player.status === 'unfit' ? 'Unfit' : 'Out';
            let badgeClass = player.status === 'ready' ? 'active-green' : player.status === 'unfit' ? 'active-orange' : 'active-red';
console.log(player);

container.innerHTML += `
<div
    onclick="deleteCampPlayer(${player.id})"
    style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:8px 12px;
        margin-bottom:6px;
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:6px;
        cursor:pointer;
    "
>

    <span style="font-weight:600; color:#1e293b;">
        <i class="fa-solid fa-user"></i>
        ${escapeHtml(player.player_name)}
    </span>

    <span class="metric-pill ${badgeClass}" style="margin:0;font-size:0.75rem;">
        ${badgeText}
    </span>

</div>`;
            
        });

        if (document.getElementById("hcTotalPlayersCount")) document.getElementById("hcTotalPlayersCount").innerText = players.length;
        if (document.getElementById("hcReadyCount")) document.getElementById("hcReadyCount").innerText = counts.ready;
        if (document.getElementById("hcUnfitCount")) document.getElementById("hcUnfitCount").innerText = counts.unfit;
        if (document.getElementById("hcInjuredCount")) document.getElementById("hcInjuredCount").innerText = counts.injured;
    }

    /**
     * 3. TRAINING LOGS SCHEDULER CONTROLLER
     */
    function populateDrillChecklist() {
        const wrapper = document.getElementById("hcDrillLibraryWrapper");
        if (!wrapper) return;
        wrapper.innerHTML = "";
        
        DRILL_LIBRARY.forEach(drill => {
            wrapper.innerHTML += `
                <label style="display:flex; align-items:center; gap:8px; font-weight:500; cursor:pointer;">
                    <input type="checkbox" name="hc_drills" value="${drill}"> ${drill}
                </label>`;
        });
    }

    async function saveWorkoutLog() {
        const selectedDrills = Array.from(document.querySelectorAll('input[name="hc_drills"]:checked')).map(cb => cb.value);
        const payload = {
            action: "save_training",
            training_date: document.getElementById("hcTrainingDate").value,
            training_time: document.getElementById("hcTrainingTime").value,
            focus_type: document.getElementById("hcTrainingType").value,
            selected_drills: selectedDrills.join(", "),
            coaching_directives: document.getElementById("hcTrainingNotes").value
        };

        if (!payload.training_date || !payload.training_time || !payload.focus_type) {
            return alert("Please complete all required Date, Time, and Focus fields.");
        }

        const result = await sendTacticalServerRequest(payload);
        if (result.success) {
            document.getElementById("hcTrainingDate").value = "";
            document.getElementById("hcTrainingTime").value = "";
            document.getElementById("hcTrainingNotes").value = "";
            document.querySelectorAll('input[name="hc_drills"]:checked').forEach(cb => cb.checked = false);
            fetchTrainingLogs();
        }
    }

    async function fetchTrainingLogs() {
        const result = await sendTacticalServerRequest({ action: "get_training" });
        if (result.success && result.data) {
            renderTrainingTable(result.data);
        }
    }

    function renderTrainingTable(logs) {
        const tbody = document.getElementById("hcTrainingTableBody");
        if (!tbody) return;
        tbody.innerHTML = "";

        if (logs.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#94a3b8;">No logs saved in the database yet.</td></tr>`;
            return;
        }

        logs.forEach(log => {
            tbody.innerHTML += `
                <tr>
                    <td><strong>${log.training_date}</strong><br><small style="color:#64748b">${log.training_time}</small></td>
                    <td><span style="background:#e0f2fe; color:#0369a1; padding:3px 8px; border-radius:4px; font-size:0.8rem; font-weight:600;">${escapeHtml(log.focus_type)}</span></td>
                    <td style="max-width:220px; font-size:0.85rem; color:#334155;">${escapeHtml(log.selected_drills || 'None Selected')}</td>
                    <td style="font-size:0.85rem; font-style:italic; color:#475569;">${escapeHtml(log.coaching_directives || '-')}</td>
                    <td><button class="hc-kbd-btn-primary log-delete-trigger" data-id="${log.id}" style="padding:4px 8px; font-size:0.75rem; background:#ef4444;"><i class="fa-solid fa-trash"></i></button></td>
                </tr>`;
        });

        // Attach dynamic delete button clicks safely
        document.querySelectorAll(".log-delete-trigger").forEach(btn => {
            btn.addEventListener("click", async () => {
                if (!confirm("Remove this training layout profile entry?")) return;
                const id = btn.getAttribute("data-id");
                await sendTacticalServerRequest({ action: "delete_training", id: id });
                fetchTrainingLogs();
            });
        });
    }

    /**
     * GLOBAL SYSTEM UTILITIES
     */
    async function sendTacticalServerRequest(payload) {
        try {
            const response = await fetch("tactic.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            return await response.json();
        } catch (err) {
            console.error("Async Engine Error Connection Failed:", err);
            return { success: false };
        }
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }
});




// field note
document.addEventListener("DOMContentLoaded", () => {
    const court = document.getElementById("tacticalCourt");
    const ball = document.getElementById("handballBall");
    const strategySelect = document.getElementById("strategySelect");
    
    if (!court || !ball) return;

    let ballClickCount = 0;
    let ballVisibleState = true;
    let activeDraggedElement = null;

    const FORMATION_PRESETS = {
        "6-0 Defense": { "pivot": {top:"72%", left:"15%"}, "back-left": {top:"70%", left:"32%"}, "back-right": {top:"68%", left:"48%"}, "wing-left": {top:"68%", left:"55%"}, "center-back": {top:"70%", left:"70%"}, "wing-right": {top:"72%", left:"85%"}, "goalkeeper": {top:"88%", left:"50%"} },
        "5-1 Defense": { "pivot": {top:"52%", left:"50%"}, "back-left": {top:"72%", left:"15%"}, "back-right": {top:"70%", left:"32%"}, "wing-left": {top:"70%", left:"50%"}, "center-back": {top:"70%", left:"68%"}, "wing-right": {top:"72%", left:"85%"}, "goalkeeper": {top:"88%", left:"50%"} },
        "3-2-1 Defense": { "pivot": {top:"42%", left:"50%"}, "back-left": {top:"58%", left:"28%"}, "back-right": {top:"58%", left:"72%"}, "wing-left": {top:"72%", left:"15%"}, "center-back": {top:"70%", left:"50%"}, "wing-right": {top:"72%", left:"85%"}, "goalkeeper": {top:"88%", left:"50%"} },
        "4-2 Mobile Block": { "pivot": {top:"55%", left:"35%"}, "back-left": {top:"55%", left:"65%"}, "back-right": {top:"72%", left:"20%"}, "wing-left": {top:"70%", left:"40%"}, "center-back": {top:"70%", left:"60%"}, "wing-right": {top:"72%", left:"80%"}, "goalkeeper": {top:"88%", left:"50%"} },
        "1-5 Press": { "pivot": {top:"40%", left:"15%"}, "back-left": {top:"40%", left:"35%"}, "back-right": {top:"40%", left:"50%"}, "wing-left": {top:"40%", left:"65%"}, "center-back": {top:"40%", left:"85%"}, "wing-right": {top:"72%", left:"50%"}, "goalkeeper": {top:"88%", left:"50%"} },
        "5+1 Man Lockdown": { "pivot": {top:"45%", left:"50%"}, "back-left": {top:"72%", left:"12%"}, "back-right": {top:"70%", left:"30%"}, "wing-left": {top:"68%", left:"48%"}, "center-back": {top:"70%", left:"70%"}, "wing-right": {top:"72%", left:"88%"}, "goalkeeper": {top:"88%", left:"50%"} },
        "3-3 Split Line": { "pivot": {top:"50%", left:"20%"}, "back-left": {top:"50%", left:"50%"}, "back-right": {top:"50%", left:"80%"}, "wing-left": {top:"72%", left:"20%"}, "center-back": {top:"70%", left:"50%"}, "wing-right": {top:"72%", left:"80%"}, "goalkeeper": {top:"88%", left:"50%"} },
        "Aggressive 6-0 Line": { "pivot": {top:"65%", left:"12%"}, "back-left": {top:"63%", left:"28%"}, "back-right": {top:"62%", left:"45%"}, "wing-left": {top:"62%", left:"55%"}, "center-back": {top:"63%", left:"72%"}, "wing-right": {top:"65%", left:"88%"}, "goalkeeper": {top:"88%", left:"50%"} }
    };

    for (let i = 1; i <= 6; i++) {
        const oppNode = document.createElement("div");
        oppNode.className = "player-node opponent-red";
        oppNode.innerText = "O" + i;
        oppNode.style.top = "20%";
        oppNode.style.left = (i * 14) + "%";
        court.appendChild(oppNode);
    }

    window.applyFormationPreset = function() {
        const val = strategySelect.value;
        const coords = FORMATION_PRESETS[val];
        if (coords) {
            Object.keys(coords).forEach(key => {
                const node = court.querySelector(`.player-node.${key}`);
                if (node) { node.style.top = coords[key].top; node.style.left = coords[key].left; }
            });
        }
    };

    court.addEventListener("click", (e) => {
        if (e.target.id === "handballBall") {
            ballClickCount++;
            if (ballClickCount === 3 && ballVisibleState) {
                ball.style.display = "none"; ballVisibleState = false; ballClickCount = 0;
            } else if (ballClickCount === 4 && !ballVisibleState) {
                ball.style.display = "block"; ballVisibleState = true; ballClickCount = 0;
            }
            e.stopPropagation(); return;
        }
        if (e.target.classList.contains("player-node")) return;
        const rect = court.getBoundingClientRect();
        ball.style.top = (((e.clientY - rect.top) / rect.height) * 100) + "%";
        ball.style.left = (((e.clientX - rect.left) / rect.width) * 100) + "%";
    });

    court.addEventListener("mousedown", (e) => { if (e.target.classList.contains("player-node")) activeDraggedElement = e.target; });
    document.addEventListener("mousemove", (e) => {
        if (!activeDraggedElement) return;
        const rect = court.getBoundingClientRect();
        let x = ((e.clientX - rect.left) / rect.width) * 100;
        let y = ((e.clientY - rect.top) / rect.height) * 100;
        if (x >= 0 && x <= 100 && y >= 0 && y <= 100) { activeDraggedElement.style.left = x + "%"; activeDraggedElement.style.top = y + "%"; }
    });
    document.addEventListener("mouseup", () => activeDraggedElement = null);

    window.updateRowColor = function(selectElement) {
        selectElement.className = "status-dropdown select-" + selectElement.value;
    };

    // --- SEPARATED SAVE FUNCTION 1: ONLY FOR THE COURT & FORMATIONS ---
    window.saveOnlyBoardState = async function() {
        const payload = {
            action: "save_only_board",
            formation: strategySelect.value,
            ball_top: ball.style.top,
            ball_left: ball.style.left,
            ball_visible: ballVisibleState
        };
        const result = await makeRequest(payload);
        if (result.success) alert("Court field configuration saved successfully!");
    };

    // --- SEPARATED SAVE FUNCTION 2: ONLY FOR THE ROSTER NAMES ---
    window.saveOnlyRosterData = async function() {
        const rosterRows = document.querySelectorAll("#rosterBody tr");
        const rosterData = [];

        rosterRows.forEach(row => {
            const key = row.getAttribute("data-target");
            const nameInput = row.querySelector(".player-name-input");
            const posInput = row.querySelector(".player-pos-input");
            const statusDropdown = row.querySelector(".status-dropdown");

            if (nameInput && posInput && statusDropdown) {
                rosterData.push({ key: key, name: nameInput.value.trim(), position: posInput.value.trim(), status: statusDropdown.value });
            }
        });

        const result = await makeRequest({ action: "save_only_roster", roster: rosterData });
        if (result.success) alert("Tactical lineup roster data saved successfully!");
    };

    async function makeRequest(payload) {
        try {
            const res = await fetch("field.php", { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(payload) });
            return await res.json();
        } catch (err) { return { success: false }; }
    }

    async function loadAllData() {
        const res = await makeRequest({ action: "load_board" });
        if (res.success) {
            if (res.board) {
                strategySelect.value = res.board.formation_selected;
                ball.style.top = res.board.ball_top; ball.style.left = res.board.ball_left;
                ballVisibleState = parseInt(res.board.ball_visible) === 1;
                ball.style.display = ballVisibleState ? "block" : "none";
                applyFormationPreset();
            }
            if (res.roster) {
                res.roster.forEach(item => {
                    const row = document.querySelector(`#rosterBody tr[data-target="${item.position_key}"]`);
                    if (row) {
                        row.querySelector(".player-name-input").value = item.player_name;
                        row.querySelector(".player-pos-input").value = item.custom_position;
                        const select = row.querySelector(".status-dropdown");
                        select.value = item.readiness_status;
                        updateRowColor(select);
                    }
                });
            }
        }
    }
    loadAllData();
});





//communi

// =========================================================================
// COACH PLAYER BROADCAST ENGINE
// =========================================================================
document.addEventListener("DOMContentLoaded", () => {
    const customDropdown = document.getElementById("customDropdown");
    const dropdownOptions = document.getElementById("dropdownOptions");
    const selectedCategoryText = document.getElementById("selectedCategoryText");
    const messageInputWrapper = document.getElementById("message-input-wrapper");
    const broadcastMessage = document.getElementById("broadcast-message");
    const broadcastBtn = document.getElementById("broadcast-btn");

    if (!customDropdown || !dropdownOptions) return; // Prevent interference on other views

    let chosenCategoryValue = "";

    // Toggle dropdown options block visibility
    customDropdown.addEventListener("click", (e) => {
        const isHidden = dropdownOptions.style.display === "none" || dropdownOptions.style.display === "";
        dropdownOptions.style.display = isHidden ? "block" : "none";
        e.stopPropagation();
    });

    // Close options box immediately if the coach clicks outside of it
    document.addEventListener("click", () => {
        dropdownOptions.style.display = "none";
    });

    // Handle interactive list selections
    dropdownOptions.querySelectorAll("li").forEach(option => {
        option.addEventListener("click", (e) => {
            chosenCategoryValue = option.getAttribute("data-value");
            
            // Set dynamic visual text node changes
            selectedCategoryText.innerHTML = `${chosenCategoryValue} <i class="fa-solid fa-chevron-down"></i>`;
            
            // Unhide the label, typing text area, and action button
            if (messageInputWrapper) {
                messageInputWrapper.style.display = "block";
            }
            
            dropdownOptions.style.display = "none";
            e.stopPropagation();
        });
    });

    // Send data asynchronously to com.php
    broadcastBtn.addEventListener("click", async () => {
        const textValue = broadcastMessage.value.trim();

        if (!chosenCategoryValue) {
            return alert("Please select a target group category first.");
        }
        if (!textValue) {
            return alert("Please type your broadcast message before hitting send.");
        }

        const payload = {
            action: "send_broadcast",
            category: chosenCategoryValue,
            message: textValue
        };

        try {
            const res = await fetch("com.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            
            const result = await res.json();

            if (result.success) {
                alert(`Message successfully sent to ${chosenCategoryValue}!`);
                broadcastMessage.value = ""; // Clear out input field
            } else {
                alert("Communication error: " + result.message);
            }
        } catch (err) {
            console.error("Networking runtime failure:", err);
            alert("Could not connect to com.php. Make sure the file exists in your project directory.");
        }
    });
});




//statistic
document.addEventListener("DOMContentLoaded", () => {
    // 1. LOAD STATE: Pull existing stats from localStorage or fall back to 0
    const metrics = JSON.parse(localStorage.getItem("handball_live_stats")) || {
        goals: 0, misses: 0, assists: 0, sm_goals: 0, sm_misses: 0,
        saves: 0, blocks: 0, steals: 0, turnovers: 0, errors: 0, suspensions: 0
    };

    // Load any saved text values for inputs as well
    const matchTitleInput = document.getElementById("hcMatchTitleInput");
    const matchNotesInput = document.getElementById("hcMatchNotesInput");
    
    if (localStorage.getItem("hc_match_title")) {
        matchTitleInput.value = localStorage.getItem("hc_match_title");
    }
    if (localStorage.getItem("hc_match_notes")) {
        matchNotesInput.value = localStorage.getItem("hc_match_notes");
    }

    const efficiencyHistory = [0];
    const tableBody = document.getElementById("hcLogRecordsTableBody");
    const saveBtn = document.getElementById("hcCommitSessionBtn");

    // 2. DISPLAY STATE: Initialize counter values on screen from memory
    Object.keys(metrics).forEach(key => {
        const element = document.getElementById(`display-${key}`);
        if (element) element.innerText = metrics[key];
    });

    // Save inputs to localStorage dynamically as the coach types
    matchTitleInput.addEventListener("input", () => {
        localStorage.setItem("hc_match_title", matchTitleInput.value);
    });
    matchNotesInput.addEventListener("input", () => {
        localStorage.setItem("hc_match_notes", matchNotesInput.value);
    });

    // Handle incremental modifiers
    document.querySelectorAll(".hc-increment, .hc-decrement").forEach(btn => {
        btn.addEventListener("click", () => {
            const target = btn.getAttribute("data-target");
            const isIncrement = btn.classList.contains("hc-increment");
            
            if (isIncrement) {
                metrics[target]++;
            } else {
                if (metrics[target] > 0) metrics[target]--;
            }

            document.getElementById(`display-${target}`).innerText = metrics[target];
            
            // Save state immediately on click so refresh doesn't lose it
            localStorage.setItem("handball_live_stats", JSON.stringify(metrics));
            recalculateLiveMetrics();
        });
    });

    function recalculateLiveMetrics() {
        const totalGoals = metrics.goals + metrics.sm_goals;
        const totalShots = totalGoals + metrics.misses + metrics.sm_misses;
        const ratio = totalShots > 0 ? Math.round((totalGoals / totalShots) * 100) : 0;

        document.getElementById("hcLiveRatingDisplay").innerText = ratio + "%";
        document.getElementById("lbl-total-shots").innerText = totalShots;
        document.getElementById("lbl-total-goals").innerText = totalGoals;
        document.getElementById("hcGraphBadgeValue").innerText = ratio + "% Efficiency";

        if (efficiencyHistory[efficiencyHistory.length - 1] !== ratio || totalShots === 0) {
            efficiencyHistory.push(ratio);
            if (efficiencyHistory.length > 10) efficiencyHistory.shift();
        }
        renderSVGWaveTrend();
    }

    function renderSVGWaveTrend() {
        const svgPath = document.getElementById("hcDynamicWavePath");
        if (!svgPath) return;

        const width = 500;
        const height = 120;
        const totalPoints = efficiencyHistory.length;
        const stepX = width / (totalPoints > 1 ? totalPoints - 1 : 1);
        let dString = "";

        efficiencyHistory.forEach((eff, i) => {
            const x = i * stepX;
            const y = height - 10 - ((eff / 100) * (height - 20));
            if (i === 0) dString += `M${x},${y}`;
            else {
                const prevX = (i - 1) * stepX;
                const prevY = height - 10 - ((efficiencyHistory[i - 1] / 100) * (height - 20));
                dString += ` C${prevX + stepX / 2},${prevY} ${prevX + stepX / 2},${y} ${x},${y}`;
            }
        });

        dString += ` L${width},${height} L0,${height} Z`;
        svgPath.setAttribute("d", dString);
    }

    // Post data to stats.php and CLEAR metrics on success
    saveBtn.addEventListener("click", async () => {
        const titleValue = matchTitleInput.value.trim();
        if (!titleValue) {
            return alert("Please enter an Opponent Name/Match context profile before saving.");
        }

        const payload = {
            action: "save_match_stats",
            match_context: titleValue,
            goals: metrics.goals,
            misses: metrics.misses,
            shots: (metrics.goals + metrics.sm_goals + metrics.misses + metrics.sm_misses),
            assists: metrics.assists,
            seven_m_goals: metrics.sm_goals,
            seven_m_shots: (metrics.sm_goals + metrics.sm_misses),
            saves: metrics.saves,
            blocks: metrics.blocks,
            steals: metrics.steals,
            turnovers: metrics.turnovers,
            errors: metrics.errors,
            suspensions: metrics.suspensions,
            notes: matchNotesInput.value.trim()
        };

        try {
            const res = await fetch("stats.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            if (data.success) {
                alert("Match metrics successfully archived in database logs!");

                // 3. WIPE STATE: The save was successful, reset everything to zero
                localStorage.removeItem("handball_live_stats");
                localStorage.removeItem("hc_match_title");
                localStorage.removeItem("hc_match_notes");

                Object.keys(metrics).forEach(key => {
                    metrics[key] = 0;
                    const el = document.getElementById(`display-${key}`);
                    if (el) el.innerText = "0";
                });
                
                matchTitleInput.value = "";
                matchNotesInput.value = "";
                efficiencyHistory.length = 0;
                efficiencyHistory.push(0);

                recalculateLiveMetrics();
                loadArchivalHistoryTable(); 
            } else {
                alert("Data rejection sequence: " + data.message);
            }
        } catch (err) {
            alert("Unable to establish communication with endpoint context engine stats.php");
        }
    });

    async function loadArchivalHistoryTable() {
        try {
            const res = await fetch("stats.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ action: "get_archived_matches" })
            });
            const data = await res.json();

            if (data.success && Array.isArray(data.matches)) {
                if (data.matches.length === 0) {
                    tableBody.innerHTML = `<tr class="hc-table-empty"><td colspan="6" style="padding:15px; text-align:center;">No match sets logged inside the database yet.</td></tr>`;
                    return;
                }

                tableBody.innerHTML = data.matches.map(m => {
                    const eff = m.shots > 0 ? Math.round((m.goals / m.shots) * 100) : 0;
                    return `
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px;"><strong>${escapeHTML(m.match_context)}</strong></td>
                            <td style="padding: 10px;">${m.goals} / ${m.shots} (${eff}%)</td>
                            <td style="padding: 10px;">${m.seven_m_goals} / ${m.seven_m_shots}</td>
                            <td style="padding: 10px;">${m.assists}</td>
                            <td style="padding: 10px;">Saves: ${m.saves} | B: ${m.blocks}</td>
                            <td style="padding: 10px;"><span style="color:#ef4444;">${m.turnovers} TO / ${m.errors} F</span></td>
                        </tr>
                    `;
                }).join("");
            }
        } catch (err) {
            console.error(err);
        }
    }

    function escapeHTML(str) {
        return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
    }

    // Initialize baseline values and load records
    recalculateLiveMetrics();
    loadArchivalHistoryTable();
});






//custom
document.addEventListener("DOMContentLoaded", () => {
    const inlineRegisterBtn = document.getElementById("hcInlineRegisterBtn");
    const inlinePlayerNameInput = document.getElementById("hcInlineNewPlayerName");
    const matrixTableBody = document.getElementById("hcMatrixTableBody");
    const wavePath = document.getElementById("hcTeamPerformancePath");
    const efficiencyBadge = document.getElementById("hcTeamEfficiencyBadge");

    const submitAnonBtn = document.getElementById("hcSubmitAnonFeedbackBtn");
    const anonCategorySelect = document.getElementById("hcAnonCategory");
    const anonMessageTextarea = document.getElementById("hcAnonMessage");

    function dynamicizeSelectColors(selectElement) {
        const val = selectElement.value;
        selectElement.style.fontWeight = "600";
        if (["Excellent", "Fully Present", "Role Model", "Highly Focused", "Perfect", "Follows Plan"].includes(val)) {
            selectElement.style.color = "#10b981"; 
        } else if (["Excused", "Late Arrival", "Neutral", "Anxious/Stressed"].includes(val)) {
            selectElement.style.color = "#f59e0b"; 
        } else {
            selectElement.style.color = "#ef4444"; 
        }
    }

    inlineRegisterBtn.addEventListener("click", async () => {
        const name = inlinePlayerNameInput.value.trim();
        if (!name) return alert("Please enter a valid name to create a record.");

        try {
            const res = await fetch("custom.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ action: "register_new_player", player_name: name })
            });
            const data = await res.json();

            if (data.success) {
                inlinePlayerNameInput.value = "";
                await loadMatrixGridData(); 
            } else {
                alert("Operation missed: " + data.message);
            }
        } catch (err) {
            alert("Network dropped during record construction pipeline execution.");
        }
    });

    submitAnonBtn.addEventListener("click", async () => {
        const messageContent = anonMessageTextarea.value.trim();
        if (!messageContent) return alert("Please type your feedback content text prior to sending.");

        try {
            const res = await fetch("custom.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    action: "submit_anonymous_feedback",
                    category: anonCategorySelect.value,
                    message: messageContent
                })
            });
            const data = await res.json();

            if (data.success) {
                alert("Message securely transmitted into the database feedback vault.");
                anonMessageTextarea.value = "";
            } else {
                alert("Error recording message feedback package: " + data.message);
            }
        } catch (err) {
            alert("Connection error delivering anonymous parameters payload.");
        }
    });

    function evaluateRowEfficiencyScore(row) {
        let score = 0;
        if (row.church_attendance === "Excellent") score += 20;
        else if (row.church_attendance === "Excused") score += 15;

        if (row.training_attendance === "Fully Present") score += 20;
        else if (row.training_attendance === "Late Arrival") score += 10;

        if (row.character_measure === "Role Model") score += 20;
        else if (row.character_measure === "Neutral") score += 15;

        if (row.game_mood === "Highly Focused") score += 20;
        else if (row.game_mood === "Anxious/Stressed") score += 10;

        if (row.respect_level === "Perfect") score += 20;
        return score;
    }

    function drawSVGPerformanceCurve(records) {
        if (!wavePath || records.length === 0) return;

        const scores = records.map(p => evaluateRowEfficiencyScore(p)).reverse();
        const latestAvg = Math.round(scores.reduce((a, b) => a + b, 0) / scores.length);
        efficiencyBadge.innerText = `${latestAvg}% Team Score`;
        
        efficiencyBadge.style.background = latestAvg >= 75 ? "#10b981" : (latestAvg >= 50 ? "#f59e0b" : "#ef4444");

        const width = 1000;
        const height = 120;
        const totalPoints = scores.length;
        const stepX = width / (totalPoints > 1 ? totalPoints - 1 : 1);
        let dString = "";

        scores.forEach((score, i) => {
            const x = i * stepX;
            const y = height - 10 - ((score / 100) * (height - 20));
            if (i === 0) dString += `M${x},${y}`;
            else {
                const prevX = (i - 1) * stepX;
                const prevY = height - 10 - ((scores[i - 1] / 100) * (height - 20));
                dString += ` C${prevX + stepX / 2},${prevY} ${prevX + stepX / 2},${y} ${x},${y}`;
            }
        });

        dString += ` L${width},${height} L0,${height} Z`;
        wavePath.setAttribute("d", dString);
    }

    window.saveRowMetricsChange = async (buttonElement, id) => {
        const rowContainer = buttonElement.closest("tr");
        const payload = {
            action: "update_player_metrics_row",
            id: id,
            church: rowContainer.querySelector(".mChurch").value,
            training: rowContainer.querySelector(".mTraining").value,
            character: rowContainer.querySelector(".mCharacter").value,
            mood: rowContainer.querySelector(".mMood").value,
            respect: rowContainer.querySelector(".mRespect").value,
            tactical: rowContainer.querySelector(".mTactical").value
        };

        try {
            buttonElement.disabled = true;
            buttonElement.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin"></i>`;
            
            const res = await fetch("custom.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            if (data.success) {
                buttonElement.style.background = "#10b981";
                buttonElement.innerHTML = `<i class="fa-solid fa-check"></i>`;
                setTimeout(() => {
                    buttonElement.style.background = "#64748b";
                    buttonElement.innerHTML = `<i class="fa-solid fa-floppy-disk"></i> Save`;
                    buttonElement.disabled = false;
                }, 1200);
                
                await loadMatrixGridData(); 
            } else {
                alert("Could not update row: " + data.message);
                buttonElement.disabled = false;
            }
        } catch (err) {
            alert("Error running inline metrics database update sequence.");
            buttonElement.disabled = false;
        }
    };

    // New Delete Action Routine
    window.deletePlayerRow = async (buttonElement, id) => {
        if (!confirm("Are you sure you want to permanently delete this player from the roster?")) return;

        try {
            buttonElement.disabled = true;
            buttonElement.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin"></i>`;

            const res = await fetch("custom.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ action: "delete_player_record", id: id })
            });
            const data = await res.json();

            if (data.success) {
                await loadMatrixGridData(); 
            } else {
                alert("Could not remove player profile: " + data.message);
                buttonElement.disabled = false;
                buttonElement.innerHTML = `<i class="fa-solid fa-trash-can"></i> Del`;
            }
        } catch (err) {
            alert("Error running row deletion process execution.");
            buttonElement.disabled = false;
        }
    };

    async function loadMatrixGridData() {
        try {
            const res = await fetch("custom.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ action: "fetch_player_discipline" })
            });
            const data = await res.json();

            if (data.success && Array.isArray(data.records)) {
                drawSVGPerformanceCurve(data.records);

                if (data.records.length === 0) {
                    matrixTableBody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">No registered records yet. Fill out the input line below to begin.</td></tr>`;
                    return;
                }

                matrixTableBody.innerHTML = data.records.map(p => `
                    <tr style="border-bottom: 1px solid #e2e8f0; background: #ffffff; transition: background 0.1s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">
                        <td style="padding: 12px 16px; font-weight: 600; color: #1e293b;">${escapeHTML(p.player_name)}</td>
                        <td style="padding: 12px 16px;">
                            <select class="mChurch" style="width: 100%; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background:#ffffff; font-size:0.85rem; outline:none;">
                                <option value="Excellent" ${p.church_attendance === 'Excellent' ? 'selected' : ''}>Present & Engaged</option>
                                <option value="Unexcused" ${p.church_attendance === 'Unexcused' ? 'selected' : ''}>Unexcused Absence</option>
                                <option value="Excused" ${p.church_attendance === 'Excused' ? 'selected' : ''}>Excused / Travel</option>
                            </select>
                        </td>
                        <td style="padding: 12px 16px;">
                            <select class="mTraining" style="width: 100%; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background:#ffffff; font-size:0.85rem; outline:none;">
                                <option value="Fully Present" ${p.training_attendance === 'Fully Present' ? 'selected' : ''}>Fully Present</option>
                                <option value="Late Arrival" ${p.training_attendance === 'Late Arrival' ? 'selected' : ''}>Late Arrival</option>
                                <option value="Absent" ${p.training_attendance === 'Absent' ? 'selected' : ''}>Absent</option>
                            </select>
                        </td>
                        <td style="padding: 12px 16px;">
                            <select class="mCharacter" style="width: 100%; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background:#ffffff; font-size:0.85rem; outline:none;">
                                <option value="Role Model" ${p.character_measure === 'Role Model' ? 'selected' : ''}>Role Model Exemplar</option>
                                <option value="Neutral" ${p.character_measure === 'Neutral' ? 'selected' : ''}>Neutral / Steady</option>
                                <option value="Needs Warning" ${p.character_measure === 'Needs Warning' ? 'selected' : ''}>Needs Warning</option>
                            </select>
                        </td>
                        <td style="padding: 12px 16px;">
                            <select class="mMood" style="width: 100%; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background:#ffffff; font-size:0.85rem; outline:none;">
                                <option value="Highly Focused" ${p.game_mood === 'Highly Focused' ? 'selected' : ''}>Highly Focused</option>
                                <option value="Distracted" ${p.game_mood === 'Distracted' ? 'selected' : ''}>Distracted</option>
                                <option value="Anxious/Stressed" ${p.game_mood === 'Anxious/Stressed' ? 'selected' : ''}>Anxious / Stressed</option>
                            </select>
                        </td>
                        <td style="padding: 12px 16px;">
                            <select class="mRespect" style="width: 100%; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background:#ffffff; font-size:0.85rem; outline:none;">
                                <option value="Perfect" ${p.respect_level === 'Perfect' ? 'selected' : ''}>Flawless Respect</option>
                                <option value="Arguing" ${p.respect_level === 'Arguing' ? 'selected' : ''}>Arguing Officials</option>
                            </select>
                        </td>
                        <td style="padding: 12px 16px;">
                            <select class="mTactical" style="width: 100%; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background:#ffffff; font-size:0.85rem; outline:none;">
                                <option value="Follows Plan" ${p.tactical_discipline === 'Follows Plan' ? 'selected' : ''}>Follows Strategy</option>
                                <option value="Erratic Play" ${p.tactical_discipline === 'Erratic Play' ? 'selected' : ''}>Erratic Breakdowns</option>
                            </select>
                        </td>
                        <td style="padding: 12px 16px; text-align: center; display: flex; gap: 6px; justify-content: center;">
                            <button onclick="saveRowMetricsChange(this, ${p.id})" style="padding: 6px 10px; background: #64748b; color: #ffffff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size:0.8rem; display: inline-flex; align-items: center; gap: 4px; transition: background 0.2s;" onmouseover="this.style.background='#475569'" onmouseout="this.style.background='#64748b'">
                                <i class="fa-solid fa-floppy-disk"></i> Save
                            </button>
                            <button onclick="deletePlayerRow(this, ${p.id})" style="padding: 6px 10px; background: #ef4444; color: #ffffff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size:0.8rem; display: inline-flex; align-items: center; gap: 4px; transition: background 0.2s;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                                <i class="fa-solid fa-trash-can"></i> Del
                            </button>
                        </td>
                    </tr>
                `).join("");

                document.querySelectorAll("#hcMatrixTableBody select").forEach(sel => {
                    dynamicizeSelectColors(sel);
                    sel.addEventListener("change", () => dynamicizeSelectColors(sel));
                });
            }
        } catch (err) {
            matrixTableBody.innerHTML = `<tr><td colspan="8" style="text-align: center; color: #ef4444; padding: 25px; font-weight:600;">Could not display grid rows safely.</td></tr>`;
        }
    }

    function escapeHTML(str) {
        if (!str) return '';
        return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    }

    loadMatrixGridData();
});




const menuToggle = document.getElementById("menuToggle");
const navLinks = document.querySelector(".nav-links");

menuToggle.addEventListener("click", () => {
    navLinks.classList.toggle("active");
});

document.querySelectorAll(".nav-links a").forEach(link => {
    link.addEventListener("click", () => {
        navLinks.classList.remove("active");
    });
});
