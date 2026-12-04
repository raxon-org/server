{{$response = Package.Raxon.Server:Cors:create(flags(), options())}}
{{$response|>object:'json'}}

