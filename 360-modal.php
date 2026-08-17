<!-- 360 Degree Virtual Tour Modal Popup Component -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>

<style>
    /* Overlay Background */
    .tour-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 5, 5, 0.88);
        backdrop-filter: blur(8px);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 99999;
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .tour-modal-overlay.active {
        display: flex;
        opacity: 1;
    }

    /* Popup Box Style */
    .tour-modal-box {
        background: #ffffff;
        width: 90%;
        max-width: 1000px;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid #d4af37;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        transform: scale(0.9);
        transition: transform 0.3s ease;
        position: relative;
    }

    .tour-modal-overlay.active .tour-modal-box {
        transform: scale(1);
    }

    /* Header Design */
    .tour-modal-header {
        background: linear-gradient(135deg, #4a0404 0%, #8b0000 100%);
        color: #fdf6e3;
        padding: 18px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #d4af37;
    }

    .tour-modal-header h3 {
        margin: 0;
        font-family: 'Cinzel', serif;
        color: #d4af37;
        font-size: 1.3rem;
        letter-spacing: 1px;
    }

    .close-modal-btn {
        background: none;
        border: none;
        color: #d4af37;
        font-size: 1.8rem;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .close-modal-btn:hover {
        transform: scale(1.2);
        color: #ffffff;
    }

    /* Viewport Area */
    #modal-panorama-view {
        width: 100%;
        height: 500px;
        background: #000;
    }

    .modal-iframe-view {
        width: 100%;
        height: 500px;
        border: none;
    }

    .tour-modal-footer {
        background: #faf6ee;
        padding: 12px 20px;
        font-size: 0.9rem;
        color: #4a0404;
        display: flex;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #ebd9b5;
    }

    /* Button Styling */
    .royal-360-btn {
        background: linear-gradient(135deg, #4a0404, #8b0000);
        color: #d4af37;
        border: 1px solid #d4af37;
        padding: 10px 20px;
        font-family: 'Cinzel', serif;
        font-weight: bold;
        font-size: 0.9rem;
        cursor: pointer;
        border-radius: 25px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .royal-360-btn:hover {
        background: #d4af37;
        color: #4a0404;
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(212, 175, 55, 0.4);
    }

    @media (max-width: 768px) {
        #modal-panorama-view, .modal-iframe-view { height: 350px; }
    }
</style>

<!-- Modal HTML -->
<div class="tour-modal-overlay" id="tourModalOverlay">
    <div class="tour-modal-box">
        <div class="tour-modal-header">
            <h3 id="modalSiteTitle">360° Virtual Heritage View</h3>
            <button class="close-modal-btn" onclick="close360Modal()">&times;</button>
        </div>
        
        <div id="modalMediaViewport"></div>

        <div class="tour-modal-footer">
            <span><strong>Interactive 360° Control:</strong> Click & drag to explore around.</span>
        </div>
    </div>
</div>

<!-- Modal Logic Script -->
<script>
    let activePannellumInstance = null;

    function open360Modal(siteTitle, mediaType, mediaSource) {
        document.getElementById('modalSiteTitle').innerText = siteTitle;
        const viewport = document.getElementById('modalMediaViewport');
        const overlay = document.getElementById('tourModalOverlay');

        if (mediaType === 'image') {
            viewport.innerHTML = '<div id="modal-panorama-view"></div>';
            if(activePannellumInstance) { try { activePannellumInstance.destroy(); } catch(e){} }

            activePannellumInstance = pannellum.viewer('modal-panorama-view', {
                "type": "equirectangular",
                "panorama": mediaSource,
                "autoLoad": true,
                "compass": true
            });
        } else if (mediaType === 'iframe') {
            viewport.innerHTML = `<iframe class="modal-iframe-view" src="${mediaSource}" allowfullscreen loading="lazy"></iframe>`;
        }

        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function close360Modal() {
        const overlay = document.getElementById('tourModalOverlay');
        overlay.classList.remove('active');
        document.body.style.overflow = 'auto';
        if(activePannellumInstance) { try { activePannellumInstance.destroy(); } catch(e){} }
    }

    document.getElementById('tourModalOverlay').addEventListener('click', function(e) {
        if(e.target === this) { close360Modal(); }
    });
</script>