<?php
// Topic 14.1: GIS Project Planning
$topic_14_1 = <<<'HTML'
<p>
    Planning sets the goal, scope, team, schedule and risks of a GIS project before any building starts.
    Structure the work into plan, design, build, test and deploy, each with a deliverable and checkpoints such as design sign-off and go-live.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Define a clear project goal and agreed scope boundaries</li>
    <li>Structure project phases and milestones from Plan to Deploy</li>
    <li>Identify required resources and risk mitigation plans</li>
</ul>

<h3>Visual Guide: Project Schedule with Milestones</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Plan (W1)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Define goal, scope, resources &amp; risks</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Design (W5)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Architecture &amp; schema (design sign-off)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Build (W5-W9)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Develop database, backend &amp; map</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Test &amp; Deploy (W12)</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Tests passed leading to go-live</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Plan &rarr; Design &rarr; Build &rarr; Test/Deploy
</div>

<h3>Goal and Scope</h3>
<ul>
    <li><strong>Goal:</strong> Define one clear sentence on the problem the project solves.</li>
    <li><strong>Scope:</strong> Specify what is in and what is out; changes to scope are agreed, not assumed.</li>
    <li><strong>Resources and risks:</strong> Identify required people, data, software, hardware and budget, and note risks—such as missing data, unclear ownership or delays—each with a mitigation plan.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Plan in small releases: a working first version beats a perfect plan.</p>
</div>
HTML;

echo $topic_14_1;
?>