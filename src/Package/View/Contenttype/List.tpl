{{$response = Package.Raxon.Server:ContentType:list(flags(), options())}}
{{$response|>object:'json'}}