<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Brazilian Portuguese strings.
 *
 * @package    qtype_ngspice
 * @copyright  2026 Adriano Ruseler
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcheck'] = 'Adicionar outra verificação';
$string['allowedparts'] = 'Componentes que os estudantes podem adicionar';
$string['allowedparts_help'] = 'Terra, nomes de nós e amperímetros estão sempre disponíveis. Não inclua fontes, a menos que a tarefa precise delas: um estudante poderia colocar na saída uma fonte com a tensão correta.';
$string['canrun'] = 'Os estudantes podem executar a simulação';
$string['check'] = 'Verificação';
$string['checkanalysis'] = 'Outra análise';
$string['checkanalysis_help'] = 'Deixe vazio para usar a análise escolhida na sua solução. Caso contrário, escreva uma linha SPICE, por exemplo .op, .tran 10u 5m, .ac dec 100 1 100k ou .dc V1 0 5 0.1. A análise escolhida pelo estudante nunca conta para a nota.';
$string['checkat'] = 'Em / nível';
$string['checkat_help'] = '* Valor em: o tempo (s), a frequência (Hz) ou o valor da varredura em que será feita a leitura. Vazio: o último ponto. Não se aplica ao ponto de operação.
* Máximo, mínimo, pico a pico, média, RMS: ignora tudo antes deste ponto. Vazio: usa todos os pontos.
* Onde cruza um nível: o nível a ser cruzado.

Os números podem ser escritos como 1m, 4,7k ou 10u.';
$string['checkchange'] = 'Alterar componentes antes';
$string['checkchange_help'] = 'Testa o circuito com outros valores, para que não seja aceita uma resposta que só funciona em um caso. Por exemplo V1=10; R1=2k, ou V1=DC 0 AC 1 para uma varredura de frequência.';
$string['checkexpected'] = 'Valor esperado';
$string['checkexpected_help'] = 'Deixe vazio para usar o valor da sua solução. M significa mili, como no SPICE: escreva 1meg para um milhão.';
$string['checkmeasure'] = 'Medida';
$string['checkname'] = 'Nome mostrado aos estudantes';
$string['checkno'] = 'Verificação {$a}';
$string['checks'] = 'Verificações';
$string['checksignal'] = 'Sinal';
$string['checksignal_help'] = 'v(out): tensão do nó chamado "out". v(a,b): tensão entre dois nós. i(VA1): corrente em um amperímetro ou fonte. Em varreduras de frequência, também db(v(out)) e phase(v(out)). Coloque um nome de nó no circuito inicial para que todos os estudantes tenham esse nó.';
$string['checksintro'] = 'Cada verificação mede um valor no circuito do estudante. A nota é a proporção dos pesos das verificações aprovadas. Verificações sem sinal são ignoradas.';
$string['checktolerance'] = 'Tolerância';
$string['checktolerance_help'] = 'Uma porcentagem do valor esperado, como 2%, ou um valor, como 10m.';
$string['checkweight'] = 'Peso';
$string['circuits'] = 'Circuitos';
$string['copystart'] = 'Copiar o circuito inicial';
$string['erroranalysis'] = 'Use .op, .tran, .ac ou .dc apenas com números.';
$string['errorexpected'] = 'Sua solução resulta em {$a}.';
$string['errornochecks'] = 'Adicione pelo menos uma verificação.';
$string['errornopart'] = 'Não há um componente chamado {$a} no circuito.';
$string['errornosignal'] = '{$a} não existe no circuito.';
$string['errornosolution'] = 'Desenhe a sua solução.';
$string['errornovalue'] = 'Não foi possível medir nenhum valor.';
$string['errornumber'] = 'Digite um número, por exemplo 5, 4,7k ou 10u.';
$string['errorrunner'] = 'O serviço de correção não responde, por isso os valores esperados não podem ser obtidos da sua solução. Preencha os valores esperados ou peça ao administrador que verifique o serviço.';
$string['errorsignal'] = 'Use v(nó), v(a,b), i(fonte), db(...) ou phase(...).';
$string['errorsolution'] = 'Sua solução não pode ser corrigida.';
$string['errorweight'] = 'O peso deve ser maior que 0.';
$string['givenchanged'] = '% foi dado na tarefa e não pode ser alterado.';
$string['loading'] = 'Carregando o circuito...';
$string['lockstart'] = 'Manter os componentes dados';
$string['lockstart_help'] = 'Os estudantes podem mover os componentes do circuito inicial, mas não alterá-los nem excluí-los.';
$string['measureat'] = 'Valor em';
$string['measureavg'] = 'Média';
$string['measurecross'] = 'Onde cruza um nível';
$string['measuremax'] = 'Máximo';
$string['measuremin'] = 'Mínimo';
$string['measurepp'] = 'Pico a pico';
$string['measurerms'] = 'RMS';
$string['notallowed'] = '% é um componente que esta tarefa não permite.';
$string['notgraded'] = 'Este circuito ainda não foi corrigido. Sua resposta está salva, e seu professor poderá corrigi-la mais tarde.';
$string['notsimulated'] = 'Não foi possível corrigir o circuito:';
$string['onesolution'] = 'Uma solução possível:';
$string['pleasedraw'] = 'Complete o circuito.';
$string['pluginname'] = 'Circuito (ngspice)';
$string['pluginname_help'] = 'Os estudantes desenham um circuito, e o servidor o simula com o ngspice e verifica os resultados.';
$string['pluginnameadding'] = 'Adicionando uma questão de circuito';
$string['pluginnameediting'] = 'Editando uma questão de circuito';
$string['pluginnamesummary'] = 'Os estudantes desenham um circuito. O servidor o simula com o ngspice e compara tensões e correntes com os valores esperados.';
$string['privacy:metadata'] = 'O tipo de questão de circuito não armazena dados pessoais. Os desenhos são enviados ao serviço de correção deste site sem nomes.';
$string['runnersecret'] = 'Segredo do serviço de correção';
$string['runnersecret_desc'] = 'O mesmo texto de NGSPICE_SECRET do serviço.';
$string['runnerstate'] = 'Estado do serviço de correção';
$string['runnerurl'] = 'Endereço do serviço de correção';
$string['runnerurl_desc'] = 'Por exemplo http://ngspice-runner:8095. Use um endereço interno que só o Moodle possa acessar.';
$string['solution'] = 'Sua solução';
$string['solution_help'] = 'Um circuito que passa em todas as verificações. Ele é testado quando você salva e mostrado aos estudantes como resposta correta, se o questionário permitir. A análise dele é usada na correção.';
$string['startdrawing'] = 'Circuito inicial';
$string['startdrawing_help'] = 'O que os estudantes veem primeiro. Normalmente as fontes, um terra e os nomes dos nós usados nas verificações.';
$string['statedown'] = 'O serviço de correção não responde neste endereço.';
$string['statenone'] = 'Defina o endereço e o segredo, salve e verifique aqui novamente.';
$string['stateok'] = 'O serviço de correção está funcionando.';
$string['statesecret'] = 'O serviço de correção responde, mas o segredo é diferente.';
$string['toolarge'] = 'O circuito é grande demais.';
$string['yourvalue'] = 'Seu circuito';
