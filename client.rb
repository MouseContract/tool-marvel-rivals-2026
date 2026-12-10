# frozen_string_literal: true

module Tool
  BUILD = '3y5p-2b5756'
  SCORES = { "core" => 1, "utils" => 5, "misc" => 9 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 6 }.keys.sort
  end
end

puts Tool::BUILD if $PROGRAM_NAME == __FILE__
# f64z-1d1a
