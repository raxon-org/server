{{$response = Package.Raxon.Server:Extension:delete(flags(), options())}}
{{$response|>object:'json'}}