<h1>Welcome to the Home Page!</h1>
<h2>Data Selection</h2>
<div class="form-service">
    <label for="selector-service">Data:</label>
    <select id="selector-service" name="chosen-data">
        <?php foreach ($data as $key => $value): ?>
            <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($value) ?></option>
        <?php endforeach; ?>
    </select>
    <button id="response-button" type="submit">Отправить</button>
</div>
<div id="result-container"></div>
<div id="pagination-container"></div>