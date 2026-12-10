{{$request = request()}}
Package: {{$request.package}}

{{if(!is.empty($request.module))}}
Module: {{$request.module|>string.uppercase.first}}

{{/if}}
{{if(!is.empty($request.submodule))}}
Submodule: {{$request.submodule|>string.uppercase.first}}

{{/if}}
{{binary()}} {{$request.package}} cors create
{{binary()}} {{$request.package}} cors domain add
{{binary()}} {{$request.package}} cors domain delete
{{binary()}} {{$request.package}} extension create
{{binary()}} {{$request.package}} extension delete
{{binary()}} {{$request.package}} public create
{{binary()}} {{$request.package}} restore
{{binary()}} {{$request.package}} setup
{{binary()}} {{$request.package}} url create
{{binary()}} {{$request.package}} url delete
