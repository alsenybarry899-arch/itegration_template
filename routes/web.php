<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello',function(){
   return view('hello');
});
Route::get('/produit/{id}',function($id){
  return view('produit',['id_produit'=>$id]);
});
Route::get('/liste/{nom}',function($nom){
  return view('listeproduit',['nom_prod'=>$nom]);
});