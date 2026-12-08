{{$response = Package.Raxon.Server:Cors:domain.delete(flags(), options())}}
{{$response|>object:'json'}}

