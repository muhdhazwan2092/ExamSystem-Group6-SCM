</main>
<dialog id="confirm" aria-labelledby="cf-title">
  <form method="dialog">
    <h2 id="cf-title"></h2>
    <p id="cf-msg"></p>
    <div id="cf-reason-wrap" hidden>
      <label for="cf-reason">Reason for rejection</label>
      <textarea id="cf-reason" rows="4" maxlength="500" aria-describedby="cf-help cf-err"></textarea>
      <p class="hint" id="cf-help">The student and administrators will see this. Be specific so the student knows what to fix. <span id="cf-count">0</span>/500</p>
      <p class="err" id="cf-err" hidden>Enter a reason of at least 5 characters.</p>
    </div>
    <div class="dlg-actions">
      <button value="cancel" class="btn ghost">Cancel</button>
      <button value="ok" class="btn" id="cf-ok" autofocus>Confirm</button>
    </div>
  </form>
</dialog>
<script src="app.js?v=<?= filemtime(__DIR__ . "/app.js") ?>"></script>
</body></html>
