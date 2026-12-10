{{$response = Package.Raxon.Server:Extension:list(flags(), options())}}
{{$response|>object:'json'}}