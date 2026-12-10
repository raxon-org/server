{{$response = Package.Raxon.Server:ContentType:delete(flags(), options())}}
{{$response|>object:'json'}}