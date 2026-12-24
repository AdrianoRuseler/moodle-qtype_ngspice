@qtype @qtype_ngspice @javascript
Feature: Grade circuit questions with ngspice
  In order to grade circuits
  As a teacher
  I need the server to simulate what students draw

  # These scenarios need the grading service at 127.0.0.1:8095 with the secret below.
  Background:
    Given the following config values are set as admin:
      | runnerurl    | http://127.0.0.1:8095  | qtype_ngspice |
      | runnersecret | a-secret-for-the-tests | qtype_ngspice |
    And the following "users" exist:
      | username | firstname | lastname |
      | teacher  | Teacher   | One      |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |
    And the following "activities" exist:
      | activity | name   | course | idnumber |
      | quiz     | Quiz 1 | C1     | quiz1    |
    And the following "question categories" exist:
      | contextlevel    | reference | name           |
      | Activity module | quiz1     | Test questions |
    And the following "questions" exist:
      | questioncategory | qtype   | name    | template |
      | Test questions   | ngspice | Divider | divider  |

  Scenario: The solution of the teacher gets full marks
    Given I am on the "Divider" "core_question > preview" page logged in as teacher
    And "Resistor" "button" should exist in the ".filter-ngspice-draw" "css_element"
    And "Voltage source" "button" should not exist in the ".filter-ngspice-draw" "css_element"
    When I press "Fill in correct responses"
    And I press "Submit and finish"
    Then I should see "With a 6 V supply"
    And I should see "4 V"
    And I should see "Mark 1.00 out of 1.00"

  Scenario: An answer waits for its grade when the service is down
    Given the following config values are set as admin:
      | runnerurl | http://127.0.0.1:9 | qtype_ngspice |
    And I am on the "Divider" "core_question > preview" page logged in as teacher
    When I press "Fill in correct responses"
    And I press "Submit and finish"
    Then I should see "This circuit has not been graded yet"

  Scenario: A wrong expected value is found when the question is saved
    Given I am on the "Divider" "core_question > edit" page logged in as teacher
    When I set the field "id_checkexpected_0" to "5"
    And I press "id_submitbutton"
    Then I should see "Your solution gives 8 V"
