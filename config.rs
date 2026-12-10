//! tool-marvel-rivals-2026 weights table (build 3y5p-2b5756).

pub const BUILD: &str = "3y5p-2b5756";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 4),
    ("utils", 9),
    ("misc", 8),
];

pub fn heavy(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// a799-5459
