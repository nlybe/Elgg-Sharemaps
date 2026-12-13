<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 *
 * Statistics of the GPX file of a map
 */

$entity = elgg_extract('entity', $vars);
if (!$entity instanceof ElggMap) {
	return;
}

$duration = function (float $seconds): string {
	$minutes = (int) round($seconds / 60);
	return sprintf('%d:%02d h', intdiv($minutes, 60), $minutes % 60);
};
$number = function (float $value, string $unit, int $decimals = 0): string {
	return number_format($value, $decimals) . " {$unit}";
};

$items = '';
foreach ($entity->getGpxStats() as $name => $value) {
	$text = match ($name) {
		'distance' => $number($value / 1000, 'km', 1),
		'total_time', 'moving_time' => $duration($value),
		'moving_speed', 'max_speed' => $number($value, 'km/h', 1),
		'heart_rate' => $number($value, 'bpm'),
		'cadence' => $number($value, 'rpm'),
		'temperature' => $number($value, '°C'),
		default => $number($value, 'm'),
	};

	$items .= elgg_format_element('div', [],
		elgg_format_element('dt', [], elgg_echo("sharemaps:gpx:{$name}")) .
		elgg_format_element('dd', [], $text)
	);
}

if ($items) {
	echo elgg_format_element('dl', ['class' => 'sharemaps-gpx-stats'], $items);
}
