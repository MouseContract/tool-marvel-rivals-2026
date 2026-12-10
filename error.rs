//! tool-marvel-rivals-2026 weights table (build 3y5p-2b5756).

pub const BUILD: &str = "3y5p-2b5756";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 6),
    ("utils", 2),
    ("misc", 6),
];

pub fn active(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// 464c-50bb
