<?php
// Topic 16.14: Create a GIS Dashboard
$topic_16_14 = <<<'HTML'
<p>A dashboard combines a map, charts and key numbers so users can see the status of a project quickly.</p>

<h3>Learning goals</h3>
<ul>
    <li>Choose the questions to answer</li>
    <li>Place KPI cards, chart and map</li>
    <li>Add filters</li>
</ul>

<h3>Visual Guide: Dashboard layout</h3>
<div style="background:#eef5fc; border:1px solid #cfe2f3; border-radius:6px; padding:18px 16px; text-align:center; margin:15px 0;">
    <div style="font-weight:bold; font-size:12px; color:#1b4f5c; margin-bottom:14px;">Dashboard layout</div>
    <div style="max-width:440px; margin:0 auto; background:#fff; border:1.5px solid #a2c4c9; border-radius:6px; padding:12px;">
        <!-- Top KPI row -->
        <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:8px; margin-bottom:10px;">
            <div style="border:1px solid #cfe2f3; border-radius:5px; padding:7px 4px; background:#fff;">
                <div style="font-size:12px; font-weight:bold; color:#1b4f5c;">12,480</div>
                <div style="font-size:9px; color:#777;">properties</div>
            </div>
            <div style="border:1px solid #cfe2f3; border-radius:5px; padding:7px 4px; background:#fff;">
                <div style="font-size:12px; font-weight:bold; color:#1b4f5c;">4.2 M</div>
                <div style="font-size:9px; color:#777;">tax due</div>
            </div>
            <div style="border:1px solid #cfe2f3; border-radius:5px; padding:7px 4px; background:#fff;">
                <div style="font-size:12px; font-weight:bold; color:#04AA6D;">78%</div>
                <div style="font-size:9px; color:#777;">collected</div>
            </div>
            <div style="border:1px solid #cfe2f3; border-radius:5px; padding:7px 4px; background:#fff;">
                <div style="font-size:12px; font-weight:bold; color:#d9534f;">22%</div>
                <div style="font-size:9px; color:#777;">arrears</div>
            </div>
        </div>
        <!-- Bottom panels row -->
        <div style="display:grid; grid-template-columns:1.15fr 1fr 0.85fr; gap:8px;">
            <!-- Bar chart -->
            <div style="border:1.5px solid #1b4f5c; border-radius:5px; padding:7px; background:#fff; text-align:center;">
                <div style="font-size:10px; font-weight:bold; color:#1b4f5c; margin-bottom:6px;">Arrears by ward</div>
                <div style="display:flex; align-items:flex-end; justify-content:space-around; height:62px; padding:0 4px; border-bottom:1px solid #ccc;">
                    <div style="width:10px; height:38px; background:#1b4f5c;"></div>
                    <div style="width:10px; height:54px; background:#1b4f5c;"></div>
                    <div style="width:10px; height:22px; background:#1b4f5c;"></div>
                    <div style="width:10px; height:44px; background:#d95f02;"></div>
                    <div style="width:10px; height:30px; background:#1b4f5c;"></div>
                </div>
                <div style="display:flex; justify-content:space-around; font-size:8px; color:#555; margin-top:2px;">
                    <span>W1</span><span>W2</span><span>W3</span><span>W4</span><span>W5</span>
                </div>
            </div>
            <!-- Map -->
            <div style="border:1.5px solid #1b4f5c; border-radius:5px; padding:7px; background:#fff; text-align:center;">
                <div style="font-size:10px; font-weight:bold; color:#1b4f5c; margin-bottom:6px;">Map</div>
                <div style="background:#eef5fc; border:1px solid #cfe2f3; padding:4px; display:grid; grid-template-columns:1fr 1fr; gap:3px; height:62px;">
                    <div style="background:#fdbe85; border:1px solid #1b4f5c;"></div>
                    <div style="background:#fff2cc; border:1px solid #1b4f5c;"></div>
                    <div style="background:#d9e2ec; border:1px solid #1b4f5c;"></div>
                    <div style="background:#fdbe85; border:1px solid #1b4f5c;"></div>
                </div>
            </div>
            <!-- Donut chart -->
            <div style="border:1.5px solid #1b4f5c; border-radius:5px; padding:7px; background:#fff; text-align:center;">
                <div style="font-size:10px; font-weight:bold; color:#1b4f5c; margin-bottom:6px;">Collection</div>
                <div style="position:relative; width:54px; height:54px; margin:4px auto 0;">
                    <svg viewBox="0 0 40 40" width="54" height="54">
                        <circle cx="20" cy="20" r="15" fill="none" stroke="#d9e2ec" stroke-width="6" />
                        <circle cx="20" cy="20" r="15" fill="none" stroke="#04AA6D" stroke-width="6" stroke-dasharray="73.5 94.2" stroke-dashoffset="23.5" />
                    </svg>
                    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); font-size:9px; font-weight:bold; color:#1b4f5c;">78%</div>
                </div>
            </div>
        </div>
    </div>
    <div style="font-size:10px; color:#d95f02; font-weight:bold; margin-top:12px;">one question per widget</div>
</div>

<h3>Building a dashboard</h3>
<ol>
    <li>List the questions the users must answer, e.g. how many properties, how much is due.</li>
    <li>Prepare the summary data (per ward) in the database or a CSV file.</li>
    <li>Place KPI cards across the top.</li>
    <li>Add a bar chart and a map that use the same data.</li>
    <li>Add filters (ward, date) that update every part together.</li>
    <li>Test on different screen sizes and with real data.</li>
</ol>

<h3>Dashboard parts</h3>
<p>Each part answers one clear question.</p>
<ul>
    <li><strong>KPI cards:</strong> A few key numbers at the top.</li>
    <li><strong>Bar chart:</strong> Compares values across wards.</li>
    <li><strong>Map:</strong> Shows where the values are high or low.</li>
    <li><strong>Filters:</strong> Ward and date controls for all parts.</li>
</ul>

<h3>Keeping the dashboard clear</h3>
<p>A dashboard works best when it stays focused.</p>
<ul>
    <li>Give each widget one question, and remove any that nobody uses.</li>
    <li>Put the most important number at the top left, where the eye starts.</li>
</ul>

<h3>Data, speed and screen sizes</h3>
<ul>
    <li><strong>Summary data:</strong> Summarise the data on the server instead of sending every record. This keeps the dashboard fast.</li>
    <li><strong>Linked views:</strong> Clicking a ward on the map can filter the charts. It helps users move from the overview to the detail.</li>
    <li><strong>Real data:</strong> Test with real numbers, because sample data hides long names and empty values.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Fewer, clearer widgets beat a crowded screen.</p>
</div>
HTML;
echo $topic_16_14;
?>