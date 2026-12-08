{{$register = Package.Raxon.Server:Init:register()}}
{{if(!is.empty($register))}}
{{Package.Raxon.Server:Import:role.system()}}
{{$options = options()}}
{{if(is.empty($options.public))}}
{{$options.public = config('server.public')}}
{{/if}}
{{$flags = flags()}}
{{Package.Raxon.Server:Setup:public.create($flags, $options)}}
{{Package.Raxon.Server:Setup:extension.list.create($flags, $options)}}
{{Package.Raxon.Server:Setup:content.type.list.create($flags, $options)}}
{{/if}}
You need to run:
- (Required) {{binary()}} raxon/server url create -name=...
- (Optional) {{binary()}} raxon/server url delete -name=...
- (Required) {{binary()}} raxon/server cors create -domain[]=...
- (Optional) {{binary()}} raxon/server cors domain add -domain[]=...
- (Optional) {{binary()}} raxon/server cors domain delete -domain[]=...

Example:
1. {{binary()}} raxon/server url create -name=api.example.com
2. {{binary()}} raxon/server url create -name=admin.example.com
3. {{binary()}} raxon/server url delete -name=api.example.com
4. {{binary()}} raxon/server cors create -domain[]='example.com' -domain[]='*.example.com'
5. {{binary()}} raxon/server cors domain add -domain[]='example.com' -domain[]='*.example.com'
6. {{binary()}} raxon/server cors domain delete -domain[]='example.com' -domain[]='*.example.com'

If you want to add a domain run 'url create' & 'cors domain add'.
