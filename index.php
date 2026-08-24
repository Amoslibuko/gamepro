<?php
require_once "auth.php";

// ===========================================
// GAME PRO
// Handball Team Management System
// ===========================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAME PRO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="dashboard-responsive.css">
</head>
<body>
<div class="coach">
    <div>
<nav class="navbar">
   <div class="logo">
   <i class="fas fa-hand-fist logo"></i>
</i>
    <h2>GAME PRO</h2>
</div>

<div class="menu-toggle" id="menuToggle">
    <i class="fa-solid fa-bars"></i>
</div>

<ul class="nav-links">
        <li class="active">
    <a href="#dashboard">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
</li>

<li>
    <a href="#match-preparation">
        <i class="fas fa-chess-board"></i> Match Preparation
    </a>
</li>

<li>
    <a href="#field-squad">
        <i class="fas fa-users"></i> Field Squad
    </a>
</li>

<li>
    <a href="#training">
        <i class="fas fa-dumbbell"></i> Training
    </a>
</li>

<li>
    <a href="#statistics">
        <i class="fas fa-chart-line"></i> Stats
    </a>
</li>

<li>
    <a href="#feedback">
        <i class="fas fa-comments"></i> Communication
    </a>
</li>

<li>
    <a href="#player-status">
        <i class="fas fa-user-check"></i> Player Status
    </a>
</li>

<li>
    <a href="#match-stats">
        <i class="fas fa-futbol"></i> Match Tracker
    </a>
</li>

<li>
    <a href="#team-performance">
        <i class="fas fa-trophy"></i> Team Performance
    </a>
</li>

</ul>
</section>
</nav>

<section class="page-title" id="dashboard">
     <!-- next match as title -->
    <section class="card next-match-bar-card">
        <div class="next-match-flex-header" id="match";>
            <div class="flex-title-row"><i class="fa-solid fa-calendar-days"></i> Next match (update)</div>
            <div class="time-badge-counter" id="countdown-timer">0d 0h 0m 0s</div>
            <div class="opponent-badge-title" id="opponent-display">Loading...</div>
        </div>
        
        <div class="hidden-inputs-carrier" style="display:none; padding: 15px; margin-top: 5px; background: #ea1a1a; border: 1px solid #ddd;">
            <input type="text" id="opponent-input" placeholder="Opponent Name" style="margin-bottom: 8px; display: block; width: 100%; padding: 5px;">
            <input type="datetime-local" id="match-time-input" style="margin-bottom: 8px; display: block; width: 100%; padding: 5px;">
            <button id="save-btn" style="padding: 5px 15px; cursor: pointer;">Save Match Data</button>
        </div>
    </section>
    <div class="profile">

    <a href="change_password.php">
        <i class="fas fa-key"></i>
    </a>

    <a href="logout.php">
        <i class="fas fa-sign-out-alt"></i>
    </a>

    <i class="fas fa-bell"></i>

    <i class="fas fa-user-circle"></i>

</div>
</section>
</div>
</div>
<main>
<div class="dashboard-container">

    <!-- match preparation -->
<section class="pre-scope" id="match-preparation">     
    <div class="hc-responsive-dashboard-grid">
        
        <section class="hc-kbd-card">
            <div class="hc-kbd-header">
                <h2><i class="fa-solid fa-clipboard-list text-primary"></i> Tactical Match Prep</h2>
                <button id="hcSaveTacticsBtn" class="hc-kbd-btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Tactics</button>
            </div>
            <div class="hc-tactical-block opponent-focus" style="margin-top:10px;">
                <div class="hc-kbd-input-group"><label>Opponent Weakness</label><textarea id="hcOpponentWeakness" rows="2" placeholder="Analyze defensive gaps or target low stamina areas..."></textarea></div>
                <div class="hc-kbd-input-group"><label>How to Capitalize (Team Advantage)</label><textarea id="hcExploitStrategy" rows="2" placeholder="Counter-strategy blueprint instructions..."></textarea></div>
            </div>
            <div class="hc-tactical-block self-focus">
                <div class="hc-kbd-input-group"><label>Our Last Match Deficiencies</label><textarea id="hcLastMatchWeakness" rows="2" placeholder="Turnovers, missed marks, conversion efficiency failures..."></textarea></div>
                <div class="hc-kbd-input-group"><label>How to Correct & Improve</label><textarea id="hcTeamCorrection" rows="2" placeholder="Correction guidelines for next training segment..."></textarea></div>
            </div>
            <div class="hc-kbd-inline-inputs">
                <div class="hc-kbd-input-group">
                    <label>Match Formation</label>
                    <select id="hcMatchFormation">
                        <option value="6-0 Zone System">6-0 Compact Flat Defense</option>
                        <option value="5-1 Chaser System">5-1 Active Chaser Shield</option>
                        <option value="3-2-1 Deep Press">3-2-1 Aggressive Deep Press</option>
                        <option value="4-2 Mobile Block">4-2 Double Center Disruptor</option>
                        <option value="1-5 Offensive Press">1-5 High-Risk Full Court Containment</option>
                        <option value="5+1 Man-Marking">5+1 Star-Player Lockdown Variant</option>
                        <option value="3-3 Split Defensive Line">3-3 Disruptive Mid-Court Neutralization</option>
                        <option value="Alternative 6-0 Aggressive">6-0 Variable Frontline Interceptor</option>
                    </select>
                </div>
                <div class="hc-kbd-input-group">
                    <label>Match Strategy</label>
                    <select id="hcMatchStrategy">
                        <option value="1st/2nd Wave Fast Break">1st/2nd Wave High-Velocity Fast Break</option>
                        <option value="7-on-6 Powerplay Empty">7-on-6 Empty Goal Powerplay Attack</option>
                        <option value="Controlled Set Play Offense">Slow Rhythm Programmed Set Play System</option>
                        <option value="Piston Motion Assault">Continuous Lateral Piston Flow Pressure</option>
                        <option value="Isolation Pivot Release">Double-Screen Isolation Center Pivot Infiltration</option>
                        <option value="Wing Target Overload">Overload Wing Attack Target Channels</option>
                        <option value="Tactical Hard Foul Delays">Defensive Tactical Hard Foul Transition Delay</option>
                        <option value="False Wing Decoy Crossings">Crossing Decoys with Back-Court Finishers</option>
                    </select>
                </div>
            </div>
        </section>

        <section class="hc-kbd-card" id="player-status">
            <div class="hc-kbd-header">
                <h2><i class="fa-solid fa-users-gear text-defense"></i> Squad Training Readiness</h2>
                <div>Total Roster: <span id="hcTotalPlayersCount" class="badge-count gray">0</span></div>
            </div>

            <div class="hc-coach-entry-box" style="margin: 15px 0; padding: 12px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px;">
                <span style="font-size: 0.82rem; font-weight: 700; display: block; margin-bottom: 6px; color: #475569;"><i class="fa-solid fa-user-plus"></i> Register Player for Training Camp</span>
                <div class="hc-kbd-inline-inputs" style="gap: 8px; margin-bottom: 0; align-items: center;">
                    <div class="hc-kbd-input-group" style="margin-bottom:0; flex: 2;"><input type="text" id="hcNewPlayerName" placeholder="Player Name (e.g. AMOS)"></div>
                    <div class="hc-kbd-input-group" style="margin-bottom:0; flex: 1; min-width: 95px;">
                        <select id="hcNewPlayerStatus">
                            <option value="ready">Fit</option>
                            <option value="unfit">Unfit</option>
                            <option value="injured">Injured</option>
                        </select>
                    </div>
                    <button id="hcSubmitPlayerBtn" class="hc-kbd-btn-primary" style="padding: 10px 14px; height: 40px; margin-top: 0;"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>

            <div class="hc-readiness-metrics-bar">
                <div class="metric-pill active-green">Fit: <span id="hcReadyCount">0</span></div>
                <div class="metric-pill active-orange">Unfit: <span id="hcUnfitCount">0</span></div>
                <div class="metric-pill active-red">Out: <span id="hcInjuredCount">0</span></div>
            </div>
            
            <div id="hcSquadReadinessContainer" class="hc-squad-readiness-stack"></div>
        </section>
    </div>
</div>
</section>
<!--training -->
    <section class="hc-kbd-card" id="training">
        <div class="hc-kbd-header"><h2><i class="fa-solid fa-calendar-days"></i> Handball Training Scheduler</h2><button id="hcSaveTrainingBtn" class="hc-kbd-btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Workout</button></div>
        <div class="hc-kbd-inline-inputs" style="margin-top:15px;">
            <div class="hc-kbd-input-group"><label>Date</label><input type="date" id="hcTrainingDate"></div>
            <div class="hc-kbd-input-group"><label>Time</label><input type="time" id="hcTrainingTime"></div>
        </div>
        <div class="hc-kbd-input-group">
            <label>Primary Focus Type</label>
            <select id="hcTrainingType">
                <option value="Tactical Synergy">Tactical Group System Synchronization</option>
                <option value="Physical Conditioning">Aerobic Capacity & Anaerobic Sprint Thresholds</option>
                <option value="Set Piece Optimization">9-Meter Direct Shot Execution Layouts</option>
                <option value="Defensive Wall Repositions">6-0 Structural Recovery Drilling</option>
                <option value="Fast Break Wave Transitions">High Speed Attack Waves & Counter Operations</option>
            </select>
        </div>
        <div class="hc-kbd-cluster">
            <h2>Drill Library Checklist</h2>
            <div id="hcDrillLibraryWrapper" class="hc-drill-library-grid"></div>
        </div>
        <div class="hc-kbd-input-group"><label>Coaching Directives</label><textarea id="hcTrainingNotes" rows="2" placeholder="Write specialized instructions for coaching assistants..."></textarea></div>

    <section class="hc-kbd-card" style="margin-top:20px;">
        <h3><i class="fa-solid fa-table-list"></i> Scheduled Training Logs</h3>
        <div class="hc-kbd-table-scroll"><table class="hc-kbd-table"><thead><tr><th>Date & Time</th><th>Focus</th><th>Drills</th><th>Notes</th><th>Actions</th></tr></thead><tbody id="hcTrainingTableBody"></tbody></table></div>
    </section>
</div>
</section>
</section>
<!-- field plan-->
 
      <div class="grid-column">
    <section class="card strategy-card" id="field-squad">
    <style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    color: #e2e8f0;
    padding: 40px 20px;
    min-height: 100vh;
}

.page-title {
    text-align: center;
    margin-bottom: 30px;
}
.page-title h2 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #f8fafc;
    letter-spacing: -0.5px;
}
.page-title p {
    color: #94a3b8;
    margin-top: 6px;
    font-size: 0.95rem;
}

/* --- Strategy Card Wrapper --- */
.strategy-card {
    max-width: 1100px;
    margin: 0 auto;
    background: rgba(15, 23, 42, 0.95);
    border: 1px solid rgba(148, 163, 184, 0.15);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}

.card-header-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.15);
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 12px;
}
.card-header-flex h2 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #f8fafc;
}

.wireframe-dropdown {
    padding: 8px 14px;
    border-radius: 8px;
    border: 1px solid rgba(148, 163, 184, 0.25);
    background: rgba(30, 41, 59, 0.9);
    color: #e2e8f0;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    outline: none;
}
.wireframe-dropdown:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.2);
}

/* --- Court Container --- */
.court-wrapper {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 24px;
    flex-wrap: wrap;
}

/* --- Realistic Handball Court (40m x 20m = 2:1 ratio) --- */
.tactical-court {
    position: relative;
    width: 100%;
    max-width: 720px;
    aspect-ratio: 2 / 1;   /* 40m x 20m */
    min-height: 320px;
    background:
        /* subtle wood/parquet texture simulation */
        repeating-linear-gradient(90deg, rgba(255,255,255,0.02) 0px, rgba(255,255,255,0.02) 1px, transparent 1px, transparent 39px),
        repeating-linear-gradient(0deg, rgba(255,255,255,0.02) 0px, rgba(255,255,255,0.02) 1px, transparent 1px, transparent 39px),
        #2e7d32;
    border: 3px solid #ffffff;
    border-radius: 4px;
    overflow: hidden;
    cursor: crosshair;
    box-shadow: 0 8px 24px rgba(0,0,0,0.5);
}

/* --- Court Markings --- */
.center-line {
    position: absolute;
    width: 100%;
    height: 2px;
    background: #fff;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
}

.center-circle {
    position: absolute;
    width: 60px;
    height: 60px;
    border: 2px solid #fff;
    border-radius: 50%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
}

/* Goal Area (6m line) — D-shaped arc */
.goal-area {
    position: absolute;
    width: 120px;
    height: 60px;
    border: 2px solid #fff;
    left: 50%;
    transform: translateX(-50%);
    pointer-events: none;
    box-sizing: border-box;
    background: rgba(255,255,255,0.04);
}
.goal-area.top {
    top: -2px;
    border-top: none;
    border-radius: 0 0 60px 60px;
}
.goal-area.bottom {
    bottom: -2px;
    border-bottom: none;
    border-radius: 60px 60px 0 0;
}

/* Goal line / goalposts */
.goal-line {
    position: absolute;
    width: 60px;
    height: 3px;
    background: #fff;
    left: 50%;
    transform: translateX(-50%);
    pointer-events: none;
}
.goal-line.top {
    top: 0;
}
.goal-line.bottom {
    bottom: 0;
}

/* Free-throw line (9m) — dashed arc */
.free-throw-arc {
    position: absolute;
    width: 180px;
    height: 90px;
    border: 2px dashed #fff;
    left: 50%;
    transform: translateX(-50%);
    pointer-events: none;
    box-sizing: border-box;
    background: rgba(255,255,255,0.02);
}
.free-throw-arc.top {
    top: -2px;
    border-top: none;
    border-radius: 0 0 90px 90px;
}
.free-throw-arc.bottom {
    bottom: -2px;
    border-bottom: none;
    border-radius: 90px 90px 0 0;
}

/* 7-meter penalty line */
.penalty-line {
    position: absolute;
    width: 14px;
    height: 2px;
    background: #fff;
    left: 50%;
    transform: translateX(-50%);
    pointer-events: none;
}
.penalty-line.top {
    top: 70px;
}
.penalty-line.bottom {
    bottom: 70px;
}

/* Corner arcs (quarter circles) */
.corner-arc {
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid #fff;
    pointer-events: none;
}
.corner-arc.tl {
    top: -2px; left: -2px;
    border-top: none; border-left: none;
    border-radius: 0 0 20px 0;
}
.corner-arc.tr {
    top: -2px; right: -2px;
    border-top: none; border-right: none;
    border-radius: 0 0 0 20px;
}
.corner-arc.bl {
    bottom: -2px; left: -2px;
    border-bottom: none; border-left: none;
    border-radius: 0 20px 0 0;
}
.corner-arc.br {
    bottom: -2px; right: -2px;
    border-bottom: none; border-right: none;
    border-radius: 20px 0 0 0;
}

/* Substitution area lines (4m from sideline, 15m long) — simplified tick marks */
.substitution-tick {
    position: absolute;
    width: 8px;
    height: 2px;
    background: rgba(255,255,255,0.5);
    pointer-events: none;
}
.substitution-tick.left-top {
    top: 25%; left: 0;
}
.substitution-tick.left-bottom {
    bottom: 25%; left: 0;
}
.substitution-tick.right-top {
    top: 25%; right: 0;
}
.substitution-tick.right-bottom {
    bottom: 25%; right: 0;
}

/* Side lines (already border, but we can add dashed extension for coach area if needed) */

/* --- Player Nodes --- */
.player-node {
    position: absolute;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    color: #fff;
    font-weight: 700;
    font-size: 0.82rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: move;
    user-select: none;
    transform: translate(-50%, -50%);
    box-shadow: 0 3px 6px rgba(0,0,0,0.4), 0 0 0 2px rgba(255,255,255,0.2);
    z-index: 10;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.player-node:hover {
    transform: translate(-50%, -50%) scale(1.15);
    box-shadow: 0 5px 12px rgba(0,0,0,0.5), 0 0 0 3px rgba(255,255,255,0.4);
    z-index: 15;
}
.player-node.opponent-red {
    background: linear-gradient(135deg, #dc2626, #991b1b);
    border: 2px solid #fff;
}
.player-node.blue-team {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    border: 2px solid #fff;
}

/* Ball */
.handball-ball {
    position: absolute;
    width: 16px;
    height: 16px;
    background: radial-gradient(circle at 30% 30%, #ffbb33, #e65100);
    border: 2px solid #fff;
    border-radius: 50%;
    transform: translate(-50%, -50%);
    z-index: 20;
    box-shadow: 0 2px 6px rgba(0,0,0,0.5);
    animation: ball-bounce 1.5s ease-in-out infinite;
}
@keyframes ball-bounce {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    50% { transform: translate(-50%, -55%) scale(1.05); }
}

/* --- Legend / Sidebar --- */
.court-legend {
    min-width: 200px;
    max-width: 260px;
}
.court-legend h3 {
    font-size: 1rem;
    font-weight: 700;
    color: #f8fafc;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.15);
}
.legend-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 0.85rem;
    color: #cbd5e1;
}
.legend-dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
    flex-shrink: 0;
}
.legend-dot.blue { background: linear-gradient(135deg, #2563eb, #1e40af); }
.legend-dot.red { background: linear-gradient(135deg, #dc2626, #991b1b); }
.legend-dot.ball { background: radial-gradient(circle at 30% 30%, #ffbb33, #e65100); border-color: #fff; width: 14px; height: 14px; }

.legend-line {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 0.85rem;
    color: #cbd5e1;
}
.line-sample {
    width: 24px;
    height: 2px;
    background: #fff;
    flex-shrink: 0;
}
.line-sample.dashed {
    background: repeating-linear-gradient(90deg, #fff 0px, #fff 4px, transparent 4px, transparent 8px);
    height: 2px;
}

/* --- Roster Table --- */
.roster-preview-block {
    margin-top: 24px;
}
.roster-preview-block h3 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #f8fafc;
    margin-bottom: 12px;
}

.roster-wireframe-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}
.roster-wireframe-table thead tr {
    background: rgba(30, 41, 59, 0.8);
    text-align: left;
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
}
.roster-wireframe-table th {
    padding: 10px 12px;
    color: #94a3b8;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.roster-wireframe-table tbody tr {
    border-bottom: 1px solid rgba(148, 163, 184, 0.08);
    transition: background 0.15s;
}
.roster-wireframe-table tbody tr:hover {
    background: rgba(30, 41, 59, 0.5);
}
.roster-wireframe-table td {
    padding: 10px 12px;
    color: #e2e8f0;
}
.roster-wireframe-table input {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 6px;
    background: rgba(15, 23, 42, 0.6);
    color: #e2e8f0;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.roster-wireframe-table input:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
}
.roster-wireframe-table input::placeholder {
    color: #64748b;
}

/* Status Dropdown */
.status-dropdown {
    padding: 8px 10px;
    border-radius: 6px;
    font-weight: 600;
    color: #fff;
    border: none;
    cursor: pointer;
    width: 100%;
    font-size: 0.85rem;
    outline: none;
}
.status-dropdown.select-red { background-color: #dc2626; }
.status-dropdown.select-green { background-color: #16a34a; }
.status-dropdown.select-yellow { background-color: #ca8a04; }

/* Buttons */
.save-btn-split {
    cursor: pointer;
    padding: 8px 16px;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: transform 0.15s, box-shadow 0.15s;
}
.save-btn-split:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}
.btn-blue { background: linear-gradient(135deg, #2563eb, #1e40af); }
.btn-green { background: linear-gradient(135deg, #16a34a, #166534); }

.roster-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 16px;
    flex-wrap: wrap;
    gap: 12px;
}

    </style>

    <div class="card-header-flex" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;">
        <h2>Strategy Configuration</h2>
        <select class="wireframe-dropdown" id="strategySelect" onchange="applyFormationPreset()" style="padding: 8px; border-radius: 4px; border: 1px solid #cbd5e1; font-weight: 600;">
            <option value="6-0 Defense">Standard 6-0 Closed Zone</option>
            <option value="5-1 Defense">Active 5-1 (Advanced Pivot Checker)</option>
            <option value="3-2-1 Defense">Aggressive 3-2-1 Deep Press</option>
            <option value="4-2 Mobile Block">4-2 Mobile Center Disruptor</option>
            <option value="1-5 Press">1-5 High Offensive Full Press</option>
            <option value="5+1 Man Lockdown">5+1 Target Lockdown Variant</option>
            <option value="3-3 Split Line">3-3 Split Neutralization Line</option>
            <option value="Aggressive 6-0 Line">6-0 Aggressive Frontline Interceptor</option>
        </select>
    </div>
    
    <div class="tactical-court" id="tacticalCourt">
        <!-- Court Markings -->
        <div class="goal-crease top-crease"></div>
        <div class="free-throw-line top-free-throw"></div>
        <div class="penalty-mark top-penalty"></div>

        <div class="center-line"></div>
        <div class="center-circle"></div>

        <div class="goal-crease bottom-crease"></div>
        <div class="free-throw-line bottom-free-throw"></div>
        <div class="penalty-mark bottom-penalty"></div>
        
        
        <!-- Ball Position -->
        <div class="handball-ball" id="handballBall" style="top: 22%; left: 65%;"></div>

        <!-- Blue Team (2, 4, 6, 7, 5, 9) -->
        <div class="player-node blue-team wing-left" style="top: 78%; left: 12%;">2</div>
        <div class="player-node blue-team back-left" style="top: 78%; left: 28%;">4</div>
        <div class="player-node blue-team pivot" style="top: 76%; left: 45%;">6</div>
        <div class="player-node blue-team center-back" style="top: 76%; left: 55%;">7</div>
        <div class="player-node blue-team back-right" style="top: 78%; left: 72%;">5</div>
        <div class="player-node blue-team wing-right" style="top: 80%; left: 88%;">9</div>
    </div>

    <div class="roster-preview-block" style="margin-top: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3>Roster GAME HANDLERS</h3>
            <button class="save-btn-split btn-blue" onclick="saveOnlyBoardState()"><i class="fa-solid fa-layer-group"></i> Save Board State</button>
        </div>
        <table class="roster-wireframe-table" style="width:100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr style="background: #f1f5f9; text-align: left; border-bottom: 2px solid #cbd5e1;">
                    <th style="padding: 8px;">Player Name</th>
                    <th style="padding: 8px;">Position Label</th>
                    <th style="padding: 8px;">Game-Readiness Status</th>
                </tr>
            </thead>
            <tbody id="rosterBody">
                <tr data-target="pivot"><td><input type="text" class="player-name-input" placeholder="Enter Name..."></td><td><input type="text" class="player-pos-input" value="Pivot"></td><td><select class="status-dropdown select-green" onchange="updateRowColor(this)"><option value="red">Can Handle (Red)</option><option value="green" selected>100% Ready (Green)</option><option value="yellow">Cannot Handle (Yellow)</option></select></td></tr>
                <tr data-target="back-left"><td><input type="text" class="player-name-input" placeholder="Enter Name..."></td><td><input type="text" class="player-pos-input" value="Back Left"></td><td><select class="status-dropdown select-green" onchange="updateRowColor(this)"><option value="red">Can Handle (Red)</option><option value="green" selected>100% Ready (Green)</option><option value="yellow">Cannot Handle (Yellow)</option></select></td></tr>
                <tr data-target="back-right"><td><input type="text" class="player-name-input" placeholder="Enter Name..."></td><td><input type="text" class="player-pos-input" value="Back Right"></td><td><select class="status-dropdown select-green" onchange="updateRowColor(this)"><option value="red">Can Handle (Red)</option><option value="green" selected>100% Ready (Green)</option><option value="yellow">Cannot Handle (Yellow)</option></select></td></tr>
                <tr data-target="wing-left"><td><input type="text" class="player-name-input" placeholder="Enter Name..."></td><td><input type="text" class="player-pos-input" value="Wing Left"></td><td><select class="status-dropdown select-green" onchange="updateRowColor(this)"><option value="red">Can Handle (Red)</option><option value="green" selected>100% Ready (Green)</option><option value="yellow">Cannot Handle (Yellow)</option></select></td></tr>
                <tr data-target="center-back"><td><input type="text" class="player-name-input" placeholder="Enter Name..."></td><td><input type="text" class="player-pos-input" value="Center Back"></td><td><select class="status-dropdown select-green" onchange="updateRowColor(this)"><option value="red">Can Handle (Red)</option><option value="green" selected>100% Ready (Green)</option><option value="yellow">Cannot Handle (Yellow)</option></select></td></tr>
                <tr data-target="wing-right"><td><input type="text" class="player-name-input" placeholder="Enter Name..."></td><td><input type="text" class="player-pos-input" value="Wing Right"></td><td><select class="status-dropdown select-green" onchange="updateRowColor(this)"><option value="red">Can Handle (Red)</option><option value="green" selected>100% Ready (Green)</option><option value="yellow">Cannot Handle (Yellow)</option></select></td></tr>
                <tr data-target="goalkeeper"><td><input type="text" class="player-name-input" placeholder="Enter Name..."></td><td><input type="text" class="player-pos-input" value="Goalkeeper"></td><td><select class="status-dropdown select-green" onchange="updateRowColor(this)"><option value="red">Can Handle (Red)</option><option value="green" selected>100% Ready (Green)</option><option value="yellow">Cannot Handle (Yellow)</option></select></td></tr>
            </tbody>
        </table>
    </div>
</section>
<button class="save-btn-split btn-green" onclick="saveOnlyRosterData()"><i class="fa-solid fa-user-check"></i> Save Roster Names</button>
</div>
<!-- communication-->
<div class="grid-column" style="width:100%;">          
      <section class="card communication-card" id="feedback">
    <div class="card-header-flex" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Communication to players</h2>
        <i class="fa-solid fa-bookmark ribbon-icon"></i>
    </div>
    
    <div class="wireframe-select-container" id="customDropdown" style="cursor: pointer; position: relative; border: 1px solid #cbd5e1; padding: 10px; border-radius: 6px; margin-top: 15px; background: #fff; font-weight: 600; color: #1e293b; user-select: none;">
        <div class="select-header" id="selectedCategoryText">
            Select category <i class="fa-solid fa-chevron-down"></i>
        </div>
        <ul class="select-dropdown-options" id="dropdownOptions" style="display: none; position: absolute; width: 100%; left: 0; top: 110%; z-index: 999; list-style: none; padding: 0; margin: 0; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
            <li data-value="All players" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">All players</li>
            <li data-value="Left Back" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">Left Back</li>
            <li data-value="Right Back" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">Right Back</li>
            <li data-value="Center Back" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">Center Back</li>
            <li data-value="Wing Left" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">Wing Left</li>
            <li data-value="Wing Right" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">Wing Right</li>
            <li data-value="Pivot" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">Pivot</li>
            <li data-value="Goalkeeper" style="padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">Goalkeeper</li>
            <li data-value="Leaders" style="padding: 10px; cursor: pointer;">Leaders</li>
        </ul>
    </div>
    <div class="sub-label" style="font-size: 0.78rem; color: #64748b; margin-top: 4px;">Select tactical target group classification</div>
    
    <div id="message-input-wrapper" style="display: none; margin-top: 25px;">
        <label for="broadcast-message" style="display: block; font-weight: 600; margin-bottom: 8px; color: #1e293b; font-size: 0.9rem;">
            Write your message down below:
        </label>
        <textarea id="broadcast-message" rows="5" placeholder="Type instructions, tactical shifts, or announcements for this category here..." style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #cbd5e1; box-sizing: border-box; font-family: inherit; resize: vertical; line-height: 1.5; font-size: 0.95rem;"></textarea>
        
        <button id="broadcast-btn" style="margin-top: 14px; cursor: pointer; padding: 12px 20px; background: #2563eb; color: #fff; border: none; border-radius: 6px; font-weight: 700; width: 100%; box-shadow: 0 2px 4px rgba(37,99,235,0.2); font-size: 1rem; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <i class="fa-solid fa-paper-plane"></i> Broadcast Message
        </button>
    </div>
</section>

            

<!--stats -->


<div class="hc-kbd-scope">
    
    <section class="hc-kbd-card" id="match-stats">
        <div class="hc-kbd-header" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 12px;">
            <div>
                <h2 style="margin: 0;">Live Match Tracker</h2>
                <small id="hcActiveMatchContext" style="color: #159d2c;">Active Session Mode</small>
            </div>
            <button id="hcCommitSessionBtn" class="hc-kbd-btn-success" style="cursor: pointer; padding: 10px 16px; background: #16a34a; color: white; border: none; border-radius: 6px; font-weight: bold;">
                <i class="fa-solid fa-cloud-arrow-up"></i> Save Entire Match
            </button>
        </div>

        <div class="hc-kbd-input-group" style="margin-bottom: 20px; display: flex; flex-direction: column; gap: 6px;">
            <label style="font-weight: 600; font-size: 0.9rem;">Opponent Name / Match Event Context</label>
            <input type="text" id="hcMatchTitleInput" placeholder="e.g., STRATHMORE vs Daystar" style="padding: 10px; border: 1px solid #cdcbe1; border-radius: 6px; font-size: 1rem;">
        </div>

        <div class="hc-kbd-deck-layout" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            
            <div class="hc-kbd-cluster">
                <h3><i class="fa-solid fa-fire text-attack"></i> Attack Actions</h3>
                <div class="hc-tap-grid" style="display: flex; flex-direction: column; gap: 12px;">
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Field Goals</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="goals">-</button>
                            <span id="display-goals" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="goals">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Missed Shots</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="misses">-</button>
                            <span id="display-misses" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="misses">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Assists Dispatched</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="assists">-</button>
                            <span id="display-assists" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="assists">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">7m Penalty Goals</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="sm_goals">-</button>
                            <span id="display-sm_goals" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="sm_goals">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">7m Missed Throws</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="sm_misses">-</button>
                            <span id="display-sm_misses" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="sm_misses">+</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hc-kbd-cluster">
                <h3><i class="fa-solid fa-shield-halved text-defense"></i> Defensive Wall</h3>
                <div class="hc-tap-grid" style="display: flex; flex-direction: column; gap: 12px;">
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Keeper Saves</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="saves">-</button>
                            <span id="display-saves" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="saves">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Blocks</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="blocks">-</button>
                            <span id="display-blocks" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="blocks">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Ball Steals</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="steals">-</button>
                            <span id="display-steals" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="steals">+</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hc-kbd-cluster">
                <h3><i class="fa-solid fa-scale-balanced text-discipline"></i> Discipline & Errors</h3>
                <div class="hc-tap-grid" style="display: flex; flex-direction: column; gap: 12px;">
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Turnovers</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="turnovers">-</button>
                            <span id="display-turnovers" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="turnovers">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">Technical Faults</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="errors">-</button>
                            <span id="display-errors" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="errors">+</button>
                        </div>
                    </div>
                    <div class="hc-counter-widget" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <span class="hc-counter-title">2 Min Exclusions</span>
                        <div class="hc-counter-controls">
                            <button type="button" class="hc-decrement" data-target="suspensions">-</button>
                            <span id="display-suspensions" class="hc-counter-value" style="font-weight: bold; margin: 0 10px;">0</span>
                            <button type="button" class="hc-increment" data-target="suspensions">+</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="hc-kbd-input-group margin-top" style="margin-top: 20px; display: flex; flex-direction: column; gap: 6px;">
            <label style="font-weight: 600; font-size: 0.9rem;">Live Tactical Coaching Blueprint & Notes</label>
            <textarea id="hcMatchNotesInput" rows="3" placeholder="Enter strategy alterations or individual notes..." style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; resize: vertical;"></textarea>
        </div>
    </section>
    <section class="hc-kbd-card" style="margin-top: 20px;">
        <div class="hc-kbd-summary-layout" style="display: flex; gap: 30px; align-items: center; background: #f8fafc; padding: 15px; border-radius: 8px;">
            <div class="hc-kbd-hero-score" style="display: flex; flex-direction: column;">
                <span id="hcLiveRatingDisplay" style="font-size: 2.5rem; font-weight: 800; color: #2563eb;">0%</span>
                <small style="color: #64748b; font-weight: 600; font-size: 0.75rem;">LIVE EFFICIENCY RATIO (SHOTS VS GOALS)</small>
            </div>
            <div class="hc-kbd-pills-grid" style="display: flex; gap: 15px;">
                <div class="hc-kbd-pill" style="background: #fff; padding: 10px 20px; border: 1px solid #e2e8f0; border-radius: 6px; text-align: center;"><span class="hc-pill-lbl" style="display:block; font-size:0.8rem; color:#64748b;">Total Shots</span><span class="hc-pill-val" id="lbl-total-shots" style="font-size:1.4rem; font-weight:700;">0</span></div>
                <div class="hc-kbd-pill" style="background: #fff; padding: 10px 20px; border: 1px solid #e2e8f0; border-radius: 6px; text-align: center;"><span class="hc-pill-lbl" style="display:block; font-size:0.8rem; color:#64748b;">Total Goals</span><span class="hc-pill-val" id="lbl-total-goals" style="font-size:1.4rem; font-weight:700;">0</span></div>
            </div>
        </div>
    </section>

    <section class="hc-kbd-card" style="margin-top: 20px;">
        <div class="hc-kbd-graph-meta" style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span class="hc-graph-title" style="font-weight: 600; color: #1e293b;"><i class="fa-solid fa-chart-line"></i> Shot Efficiency Wave Trend</span>
            <span class="hc-graph-badge" id="hcGraphBadgeValue" style="background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.85rem;">0% Efficiency</span>
        </div>
        <div class="hc-kbd-svg-wrapper" style="border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; overflow: hidden; height: 120px;">
            <svg viewBox="0 0 500 120" id="hcDynamicWaveSvg" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                <path id="hcDynamicWavePath" d="M0,120 L500,120 Z" fill="url(#hcGraphGrad)" stroke="#2563eb" stroke-width="2.5"></path>
                <defs>
                    <linearGradient id="hcGraphGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.45"/>
                        <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </section>

 <!-- statistics -->

    <section class="hc-kbd-card" style="margin-top: 20px;" id="statistics">
        <h3><i class="fa-solid fa-database"></i> statistics</h3>
        <div class="hc-kbd-table-scroll" style="overflow-x: auto; margin-top: 10px;">
            <table class="hc-kbd-table" id="hcArchivedHistoryTable" style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1;">
                        <th style="padding: 10px;">Context Match</th>
                        <th style="padding: 10px;">Scoring Efficiency</th>
                        <th style="padding: 10px;">7m Ext.</th>
                        <th style="padding: 10px;">Assists</th>
                        <th style="padding: 10px;">Defensive Saves</th>
                        <th style="padding: 10px;">Errors (TO/F)</th>
                    </tr>
                </thead>
                <tbody id="hcLogRecordsTableBody">
                    <tr class="hc-table-empty"><td colspan="6" style="padding: 15px; text-align: center; color: #64748b;">Loading logs from database...</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
</section>


        <div class="grid-column">
            
<!--Team performance-->
<div>
 <section class="hc-kbd-card"id="team-performance" style="margin-top: 30px; border: 1px solid #e2e8f0; padding: 24px; border-radius: 12px; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);" >
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-chart-line" style="color: #10b981;"></i> Team Performance Index
            </h2>
            <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.875rem;">Dynamic analytics wave updating instantly as metrics change</p>
        </div>
        <span id="hcTeamEfficiencyBadge" style="background: #10b981; color: #ffffff; padding: 6px 14px; border-radius: 9999px; font-size: 0.85rem; font-weight: 700; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2);">--% Score</span>
    </div>

    <div style="background: #f8fafc; border-radius: 8px; padding: 16px; border: 1px solid #f1f5f9;">
        <svg viewBox="0 0 1000 120" style="width: 100%; height: 120px; display: block; overflow: visible;">
            <defs>
                <linearGradient id="hcWaveGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.2" />
                    <stop offset="100%" stop-color="#3b82f6" stop-opacity="0.0" />
                </linearGradient>
            </defs>
            <path id="hcTeamPerformancePath" d="M0,120 L1000,120 Z" fill="url(#hcWaveGrad)" stroke="#3b82f6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="transition: d 0.4s ease;"></path>
        </svg>
    </div>


<section class="hc-kbd-card" style="margin-top: 30px; border: 1px solid #e2e8f0; padding: 24px; border-radius: 12px; background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
    <div style="margin-bottom: 20px;">
        <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-table-list" style="color: #3b82f6;"></i> Player Roster Matrix Ledger
        </h3>
        <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.875rem;">Manage status inline. Use the bottom entry row to instantly add a new profile.</p>
    </div>

    <div style="overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 8px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem; min-width: 1050px;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569; width: 180px;">Player Name</th>
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569;">Church Attendance</th>
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569;">Training Presence</th>
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569;">Character Measure</th>
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569;">Game Focus/Mood</th>
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569;">Respect Level</th>
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569;">Tactical Discipline</th>
                    <th style="padding: 14px 16px; font-weight: 600; color: #475569; text-align: center; width: 160px;">Actions</th>
                </tr>
            </thead>
            
            <tbody id="hcMatrixTableBody">
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: #64748b;">
                        <i class="fa-solid fa-circle-notch fa-spin" style="color: #3b82f6; margin-right: 8px;"></i> Loading active roster records...
                    </td>
                </tr>
            </tbody>

            <tfoot>
                <tr style="background: #f8fafc; border-top: 2px solid #e2e8f0;">
                    <td style="padding: 14px 16px;">
                        <input type="text" id="hcInlineNewPlayerName" placeholder="Enter full name..." style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 0.875rem; font-weight: 500; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#cbd5e1'">
                    </td>
                    <td colspan="6" style="padding: 14px 16px; color: #94a3b8; font-style: italic; font-size: 0.825rem; vertical-align: middle;">
                        <i class="fa-solid fa-arrow-left"></i> Instantly seed a new row profile down into the active ledger table.
                    </td>
                    <td style="padding: 14px 16px; text-align: center;">
                        <button id="hcInlineRegisterBtn" style="width: 100%; padding: 8px 14px; background: #3b82f6; color: #ffffff; border: none; border-radius: 6px; font-weight: 600; font-size: 0.875rem; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.2s;" onmouseover="this.style.background='#2563eb'" onmouseout="this.style.background='#3b82f6'">
                            <i class="fa-solid fa-user-plus"></i> Add
                        </button>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</section>

<section class="hc-kbd-card" style="margin-top: 30px; border: 1px solid #e2e8f0; padding: 24px; border-radius: 12px; background: #ffffff; max-width: 550px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
    <h3 style="margin: 0 0 4px 0; font-size: 1.25rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-user-secret" style="color: #475569;"></i> Anonymous Team Box
    </h3>
    <p style="margin: 0 0 20px 0; color: #64748b; font-size: 0.875rem;">Submit secure concerns, alerts, or suggestions. No identifiers are traced.</p>
    
    <div style="display: flex; flex-direction: column; gap: 16px;">
        <div>
            <label style="display: block; font-size: 0.825rem; font-weight: 600; margin-bottom: 6px; color: #475569;">Category Context</label>
            <select id="hcAnonCategory" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; font-size: 0.875rem; color: #1e293b; outline: none;">
                <option value="General Suggestion">General Team Suggestion</option>
                <option value="Training Review">Training & Practice Review</option>
                <option value="Locker Room Culture">Team Culture & Morale</option>
                <option value="Strategic Tactics">Tactical System Ideas</option>
            </select>
        </div>
        <div>
            <label style="display: block; font-size: 0.825rem; font-weight: 600; margin-bottom: 6px; color: #475569;">Your Statement Message</label>
            <textarea id="hcAnonMessage" rows="4" placeholder="Write your feedback clearly... Your identity remains entirely encrypted." style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #cbd5e1; resize: vertical; box-sizing: border-box; font-family: inherit; font-size: 0.875rem; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#475569'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
        </div>
        <button id="hcSubmitAnonFeedbackBtn" style="width: 100%; padding: 12px; background: #475569; color: #ffffff; border: none; border-radius: 6px; font-weight: 600; font-size: 0.9rem; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.2s;" onmouseover="this.style.background='#334155'" onmouseout="this.style.background='#475569'">
            <i class="fa-solid fa-paper-plane"></i> Dispatch Anonymous Message
        </button>
    </div>
</section>
</section>
            
        </div>

    </div>
</div>

                        </main>
<footer>
    <p>&copy; <?php echo date("Y"); ?>  AMOS OKWAKO GAME PRO HANDBALL  System</p>
</footer>

<script src="script.js"></script>
</main>
</body>
</html>