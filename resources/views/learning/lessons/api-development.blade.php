<?php
// Topic 14.8: API Development
$topic_14_8 = <<<'HTML'
<p>
    The API is the set of web addresses through which the frontend reads and changes data.
    Define one address per resource, such as /parcels, /owners and /wards. Use standard HTTP methods: GET reads, POST creates, PUT updates and DELETE removes.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Design RESTful endpoints for spatial resources</li>
    <li>Map HTTP methods and status codes to CRUD operations</li>
    <li>Deliver GeoJSON payloads with filtering, paging and versioning</li>
</ul>

<h3>Visual Guide: Request and Response Cycle</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Web Map App</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Sends HTTP request</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 API Endpoints</div>
        <div style="padding: 6px; background: #fff; flex: 1;">GET, POST, PUT, DELETE /parcels</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Database</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Reads or updates records</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Response</div>
        <div style="padding: 6px; background: #fff; flex: 1;">200 OK + JSON / GeoJSON</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    App &rarr; Endpoints &rarr; Database &rarr; Response
</div>

<h3>Responses & Status codes</h3>
<ul>
    <li><strong>Responses:</strong> Return structured JSON for tabular records and GeoJSON for map features.</li>
    <li><strong>Status codes:</strong> Communicate outcomes clearly using HTTP status codes: 200 OK, 201 Created, 400 Bad request, 401 and 403 for access, and 404 Not found.</li>
    <li><strong>Filtering, paging and versioning:</strong> Support filtering and paging so the API returns only what the map needs. Put a version in the address (v1) so later changes do not break users.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Document each endpoint with an example request and response.</p>
</div>
HTML;

echo $topic_14_8;
?>