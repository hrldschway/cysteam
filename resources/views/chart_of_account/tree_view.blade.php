@extends('layouts.admin')

@section('title', 'Create Chart Of Account')

@section('content')
{!! $tree !!}


<style>
    .treeview, .treeview ul {
        padding: 0;
        margin: 0;
        list-style: none;
    }
    
    .treeview ul {
        background-color: white;
        margin-top: 4px;
    }
    
    .treeview .hitarea {
        height: 16px;
        width: 16px;
        margin-left: -16px;
        float: left;
        cursor: pointer;
    }
    
    .treeview li {
        margin: 0;
        padding: 3px 0pt 3px 16px;
    }
    
    .treeview a.selected {
        background-color: #eee;
    }
    
    #treecontrol { margin: 1em 0; display: none; }
    
    .treeview .hover { color: red; cursor: pointer; }
    
    .treeview .placeholder {
        height: 16px;
        width: 16px;
        display: block;
    }
    
    .filetree li { padding: 3px 0 2px 16px; }
    .filetree span.folder, .filetree span.file { padding: 1px 0 1px 16px; display: block; }
</style>
@endsection


