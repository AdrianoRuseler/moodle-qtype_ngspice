# qtype_ngspice

Moodle question type: students draw a circuit, and the server simulates it with ngspice and checks the results.
Needs filter_ngspice 0.4.0 (the drawing board) and the grading service ngspice-runner.

Install in question/type/ngspice, then set the address and secret under
Site administration > Plugins > Question types > Circuit (ngspice).

If the service is down, answers are saved and marked "Requires grading". Regrade the quiz when it is back.
Adaptive and interactive behaviours are replaced by immediate feedback.
