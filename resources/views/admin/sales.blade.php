@extends('layout.master')

@section('title')
  Sales Record
@endsection()
@section('content')
<table class="table">
  <thead class="thead-dark">
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Date</th>
      <th scope="col">Quantity</th>
      <th scope="col">Amount</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">koka</th>
      <td>12-02-2020</td>
      <td>2</td>
      <td>120</td>
    </tr>
    <tr>
      <th scope="row">Aludam</th>
      <td>12-03-2020</td>
      <td>1</td>
      <td>20</td>
    </tr>
    <tr>
      <th scope="row">Amadatse</th>
      <td>06-05-2020</td>
      <td>1</td>
      <td>150</td>
    </tr>
  </tbody>
  <tr>Total Nu:290</tr>
</table>
@endsection()