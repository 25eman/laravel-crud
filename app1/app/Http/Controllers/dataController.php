<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class dataController extends Controller
{
   public function data(){
   $detail=['mirha','ali','bilal','arham'];
     return view('data',['data'=>$detail]);
    }

      public function getdata(Request $req){
  //  return "req";
  $req->validate([
    'name'=>'required',
    'mail'=>'required',
    'pass'=>'required',

  ]);

  // row query
  // $userdata=Db::insert("insert into user(name,mail,password)values('{$req->name}','{$req->mail}','{$req->pass}')");




// query with parameter binding
//  $userdata=Db::insert("insert into user(name,mail,password)
//  values(?,?,?)",[
// $req->name,
// $req->mail,
// $req->pass
//  ]);


// laravel query bulder
// $userdata=DB::table('user')->insert([
// "name"=>$req->name,
// "mail"=>$req->mail,
// "password"=>$req->pass
// ]);



//   if($userdata){
//     return"inserted";
//   }
//   else{
//     return"Data not inserted";
//   }
  

$user=new user();
$user->name=$req->name;
$user->mail=$req->mail;
$user->password=$req->pass;
$user->save();

if($user){
    return redirect()->route("fetch");
  }
  else{
    return"Data not inserted";
  }
    }

      function fetch(){
        // $data=DB::select("select * from users");
        // $data=DB::table("users")->get();
        $data=user::all();
    return view("user.fetch",['user'=>$data]);
  }
  

  function delete($id){

//  $data=DB::delete("delete from users where id = {$id}");
// $data=DB::table('users')->delete($id);
$data=user::destroy($id);
if($data){
  return redirect()->route('fetch');  
}
else{
  return redirect()->route('fetch');  
}
}


function edit($id){
  //  $data=DB::select("select * from users where id = {$id}");
 $user=user::find($id);
  return view('user.edit',compact('user'));
}

function update(Request $req, $id){
  $std=user::find($id);
$std->name=$req->name;
$std->mail=$req->mail;
$std->password=$req->pass;

if($std->save()){
 return redirect()->route('fetch');
}
else{
   return redirect()->route('fetch');
}
}

function search(Request $req){
  $data=user::where('name','like',"%$req->search%")->get();
return view('user.fetch',['user'=>$data]);
}
}
