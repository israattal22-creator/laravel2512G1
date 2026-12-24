<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    //

    function addPost(Request $request)
    {
        DB::table('owais')->insert([
            'postTitle' => $request->postTitle,
            'postLikes' => $request->postLikes,
            'postComments' => $request->postComments,
        ]);

        return response('Post added Successfully');
    }


    function getPost(){
        return DB::table('owais')->get();
    }

    function deletePost(int $id){
        DB::table('owais')->where('id',$id)->delete();
        return response('Post deleted successfully!');
    }

    function updatePost(int $id, Request $request){

        DB::table('owais')->where('id',$id)->update([
            'postTitle' => $request->postTitle,
            'postLikes' => $request->postLikes,
            'postComments' => $request->postComments,
        ]);
    return response('Post updated Successfully');
    }


}