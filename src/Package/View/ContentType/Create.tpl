{{$response = Package.Raxon.Server:ContentType:create(flags(), options())}}
{{$response|>object:'json'}}

