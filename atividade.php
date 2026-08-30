<?php

$tarefas = [
    "Estudar HTML",
    "Estudar CSS",
    "Assistir ao jogo de futebol",
    "Publicar a análise sobre o jogo de futebol"
];

function chamarTarefa($tarefas) {
    echo "A tarefa atual é: " . $tarefas . "<br>";
}

for ($i = 0; $i < count($tarefas); $i++) {
    chamarTarefa($tarefas[$i]);
}