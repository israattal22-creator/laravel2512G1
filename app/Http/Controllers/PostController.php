<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    //

    function addPost(Request $request)
    {
        DB::table('post')->insert([
            'title' => $request->postTitle,
            'likes' => $request->postLikes,
            'comments' => $request->postComments,
        ]);

        return response('Post added Successfully');
    }


    function getPost(){
        return DB::table('post')->get();
    }

    function deletePost(int $id){
        DB::table('post')->where('id',$id)->delete();
        return response('Post deleted successfully!');
    }

    function updatePost(int $id, Request $request){

        DB::table('post')->where('id',$id)->update([
            'title' => $request->postTitle,
            'likes' => $request->postLikes,
            'comments' => $request->postComments,
        ]);
    return response('Post updated Successfully');
    }


}