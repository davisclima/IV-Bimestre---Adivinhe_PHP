<?php

print("\n--------ADIVINHE O NUMERO--------\n\nEscolha um valor minimo e maximo que o numero pode assumir\n\nRESTRIÇOES:\n1- Valor minimo > -1.000.000\n2- Valor maximo < 1.000.000\n3- O valor minimo tem que ser menor ou igual que o maximo\n");

$CHANCES = 3;
$TRY = 1;
$ADV = 1000001;

$MIN = readline("\nInforme o valor minimo do numero: ");
$MAX = readline("\nInforme o valor maximo do numero: ");


while($MIN <= -1000000 || $MAX >= 1000000 || $MIN > $MAX){
  $MIN = readline("\nInforme o valor minimo dentro das restriçoes: ");
  $MAX = readline("\nInforme o valor maximo dentro das restriçoes: ");
  }

$NUM = mt_rand($MIN,$MAX);

print("\nSorteando um numero...\n\n");

while($ADV != $NUM){
if($CHANCES == 0){
  print("\nAcabou suas chances, o numero era $NUM");
  break;
}
    if($CHANCES == 1){
        $ADV = readline("Ultima chance, tente adivinhar o numero entre $MIN e $MAX: ");
    }else{
        $ADV = readline("Voce tem $CHANCES chances, tente adivinhar o numero entre $MIN e $MAX: ");
    }
  
while($ADV > $MAX || $ADV < $MIN){
    print("\nValor informado incorreto\n");
  
    if($CHANCES == 1){
      $ADV = readline("Ultima chance, tente adivinhar o numero entre $MIN e $MAX: ");
    }else{
    $ADV = readline("\nVoce tem $CHANCES chances, tente adivinhar o numero entre $MIN e $MAX: ");
    }
  }

  if ($ADV == $NUM){
    if ($TRY == 1){
      print("\nVoce adivinhou o numero de primeira! \u{1F44F}");
      break;
      }
      else{
      print("\nVoce adivinhou o numero, foram necessarias $TRY tentativas");
        break;
      }
    }
    $CHANCES-=1;
    $TRY+=1;
}
?>
