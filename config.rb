# frozen_string_literal: true

module Tool
  BUILD = '3y5p-2b5756'
  SCORES = { "core" => 3, "utils" => 3, "misc" => 9 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 5 }.keys.sort
  end
end

puts Tool::BUILD if $PROGRAM_NAME == __FILE__
# 4tzn-d130
