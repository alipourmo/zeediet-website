<?php
// Convert a Persian calendar date to the ISO date used by the panel.
function jalali_to_iso(string $value): ?string
{
    $value = strtr(trim($value), array_combine(
        preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY),
        str_split('01234567890123456789')
    ));
    if (!preg_match('~^(\d{4})[./-](\d{1,2})[./-](\d{1,2})$~', $value, $m)) return null;
    [, $year, $month, $day] = array_map('intval', $m);
    if ($year < 1300 || $year > 1499 || $month < 1 || $month > 12 || $day < 1 || $day > 31) return null;
    $calendar = IntlCalendar::createInstance('UTC', 'fa_IR@calendar=persian');
    $calendar->setLenient(false);
    $calendar->clear();
    $calendar->set($year, $month - 1, $day, 12, 0, 0);
    $millis = $calendar->getTime();
    if ($millis === false || $calendar->get(IntlCalendar::FIELD_YEAR) !== $year
        || $calendar->get(IntlCalendar::FIELD_MONTH) !== $month - 1
        || $calendar->get(IntlCalendar::FIELD_DAY_OF_MONTH) !== $day) return null;
    return gmdate('Y-m-d', (int)($millis / 1000));
}
