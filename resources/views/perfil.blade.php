<div>
     Eai, como vai {{ $nome }}?

     Suas tarefas são:

@foreach ($tarefas as $listas => $items)

     <li> {{ $items }} </li>

</div>

@endforeach