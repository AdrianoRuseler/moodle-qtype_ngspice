# qtype_ngspice

[![Moodle Plugin CI](https://github.com/AdrianoRuseler/moodle-qtype_ngspice/actions/workflows/moodle-ci.yml/badge.svg)](https://github.com/AdrianoRuseler/moodle-qtype_ngspice/actions/workflows/moodle-ci.yml)

Moodle question type: students draw a circuit, and the server simulates it with ngspice and checks the results.
Needs [filter_ngspice](https://github.com/AdrianoRuseler/moodle-filter_ngspice) 0.24.0 or newer (the drawing board) and the
grading service [ngspice-runner](https://github.com/AdrianoRuseler/ngspice-runner) 0.3.0 or newer. Update both together: they simulate
with the same ngspice 47, so that students see the results that are graded.

`SFFM` sources take the frequency of the carrier before that of the signal since ngspice 46. Exchange the two in older questions, also
in the changes of the checks, and regrade.

Install in question/type/ngspice, then set the address and secret under
Site administration > Plugins > Question types > Circuit (ngspice).

If the service is down, answers are saved and marked "Requires grading". Regrade the quiz when it is back.
Adaptive and interactive behaviours are replaced by immediate feedback.

## Change the code

After a change in amd/src, build it inside a Moodle 4.5 checkout with the plugin in question/type/ngspice, and commit
amd/build too:

    npm ci
    cd question/type/ngspice && npx grunt amd

The tests use the grading service. Start it with the secret of the tests:

    NGSPICE_SECRET=a-secret-for-the-tests node server.mjs      # in ngspice-runner

    export NGSPICE_RUNNER_URL=http://127.0.0.1:8095 NGSPICE_SECRET=a-secret-for-the-tests
    vendor/bin/phpunit -c question/type/ngspice
    vendor/bin/behat --tags=@qtype_ngspice

Without these variables PHPUnit skips the tests that need the service. .github/workflows/moodle-ci.yml runs all of them, and Moodle's code style checks, on every push and pull request with
Moodle 5.3, PHP 8.4 and PostgreSQL. To test every supported Moodle, from 4.5 to 5.3, start it by hand: Actions > Moodle Plugin
CI > Run workflow. Do this before a release.
