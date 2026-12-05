<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sample Delivery Fee Calculator for Internship</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
    <header class="title-bar">
        <h1>Sample Delivery Fee Calculator for Internship</h1>
        <div class="window-controls" aria-hidden="true">
            <span>_</span>
            <span>□</span>
            <span>×</span>
        </div>
    </header>
    <p class="intro">Estimate a parcel delivery cost from its dimensions, weight, and your carrier's rate.</p>

    <section class="panel" aria-label="Delivery cost calculator">
        <?php if ($errors !== []): ?>
            <p class="alert" role="alert">Please check the highlighted fields and try again.</p>
        <?php endif; ?>

        <?php if ($quote !== null): ?>
            <div class="result" aria-live="polite">
                <h2>Estimated delivery cost</h2>
                <p class="price"><?= escape($values['currency']) ?> <?= number_format($quote['delivery_cost'], 2) ?></p>
                <div class="breakdown">
                    <div><span>Volumetric weight</span><strong><?= number_format($quote['volumetric_weight'], 2) ?> kg</strong></div>
                    <div><span>Actual weight</span><strong><?= $quote['actual_weight'] === null ? 'Not provided' : number_format($quote['actual_weight'], 2) . ' kg' ?></strong></div>
                    <div><span>Chargeable weight</span><strong><?= number_format($quote['chargeable_weight'], 2) ?> kg</strong></div>
                </div>
            </div>
        <?php endif; ?>

        <form method="post">
            <h2 class="section-title">Box measurements</h2>
            <div class="grid dimensions">
                <?php foreach (['length' => 'Length', 'width' => 'Width', 'height' => 'Height'] as $key => $label): ?>
                    <div class="field">
                        <label for="<?= $key ?>"><?= $label ?> (<span class="dimension-label"><?= escape($values['dimension_unit']) ?></span>)</label>
                        <input id="<?= $key ?>" name="<?= $key ?>" type="number" min="0.01" step="any" required value="<?= escape($values[$key]) ?>" <?= isset($errors[$key]) ? 'aria-describedby="' . $key . '-error"' : '' ?>>
                        <?php if (isset($errors[$key])): ?><p class="error" id="<?= $key ?>-error"><?= escape($errors[$key]) ?></p><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="grid" style="margin-top: 16px">
                <div class="field">
                    <label for="dimension_unit">Dimension unit</label>
                    <select id="dimension_unit" name="dimension_unit">
                        <option value="cm" <?= $values['dimension_unit'] === 'cm' ? 'selected' : '' ?>>Centimeters (cm)</option>
                        <option value="in" <?= $values['dimension_unit'] === 'in' ? 'selected' : '' ?>>Inches (in)</option>
                    </select>
                    <?php if (isset($errors['dimension_unit'])): ?><p class="error"><?= escape($errors['dimension_unit']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="actual_weight">Actual weight (optional)</label>
                    <input id="actual_weight" name="actual_weight" type="number" min="0.01" step="any" value="<?= escape($values['actual_weight']) ?>" placeholder="Leave blank if unknown" aria-describedby="actual_weight-help<?= isset($errors['actual_weight']) ? ' actual_weight-error' : '' ?>">
                    <p class="subtext" id="actual_weight-help">When provided, the heavier of actual and volumetric weight is used.</p>
                    <?php if (isset($errors['actual_weight'])): ?><p class="error" id="actual_weight-error"><?= escape($errors['actual_weight']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="weight_unit">Actual weight unit</label>
                    <select id="weight_unit" name="weight_unit">
                        <option value="kg" <?= $values['weight_unit'] === 'kg' ? 'selected' : '' ?>>Kilograms (kg)</option>
                        <option value="lb" <?= $values['weight_unit'] === 'lb' ? 'selected' : '' ?>>Pounds (lb)</option>
                    </select>
                    <?php if (isset($errors['weight_unit'])): ?><p class="error"><?= escape($errors['weight_unit']) ?></p><?php endif; ?>
                </div>
            </div>

            <div class="divider"></div>
            <h2 class="section-title">Rate settings</h2>
            <div class="grid">
                <div class="field">
                    <label for="divisor">Volumetric divisor (cm³ per kg)</label>
                    <input id="divisor" name="divisor" type="number" min="1" step="any" required value="<?= escape($values['divisor']) ?>" aria-describedby="divisor-help<?= isset($errors['divisor']) ? ' divisor-error' : '' ?>">
                    <p class="subtext" id="divisor-help">A common air-shipping divisor is 5000. Check your carrier's rate rules.</p>
                    <?php if (isset($errors['divisor'])): ?><p class="error" id="divisor-error"><?= escape($errors['divisor']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="rate">Delivery rate per kg</label>
                    <input id="rate" name="rate" type="number" min="0" step="any" required value="<?= escape($values['rate']) ?>" <?= isset($errors['rate']) ? 'aria-describedby="rate-error"' : '' ?>>
                    <?php if (isset($errors['rate'])): ?><p class="error" id="rate-error"><?= escape($errors['rate']) ?></p><?php endif; ?>
                </div>
                <div class="field">
                    <label for="currency">Currency</label>
                    <select id="currency" name="currency">
                        <?php foreach (['USD', 'CAD', 'AUD', 'EUR', 'GBP', 'INR', 'PHP'] as $currency): ?>
                            <option value="<?= $currency ?>" <?= $values['currency'] === $currency ? 'selected' : '' ?>><?= $currency ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['currency'])): ?><p class="error"><?= escape($errors['currency']) ?></p><?php endif; ?>
                </div>
            </div>
            <button type="submit">Calculate delivery cost</button>
            <p class="footnote">Estimate formula: length × width × height ÷ volumetric divisor = volumetric weight. The higher of volumetric and actual weight (if entered) is multiplied by your rate. Carrier rounding, minimum charges, and surcharges are not included.</p>
        </form>
    </section>
</main>
<script src="assets/script.js"></script>
</body>
</html>
