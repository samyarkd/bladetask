import { useCallback, useState } from 'react';
import './../../css/ui/likebutton.scss';

type LikeButtonProps = {
    iconSvg: string;
};

const LikeButton = (props: LikeButtonProps) => {
    const [liked, setLiked] = useState<boolean>(false);

    const handleLike: (e: React.MouseEvent) => void = useCallback(
        (e) => {
            e.stopPropagation();
            setLiked(!liked);
        },
        [liked],
    );

    return (
        <span className="likebutton" onClick={handleLike}>
            <span
                className={`likebutton__icon ${liked ? 'likebutton__icon--liked' : ''}`}
                aria-hidden="true"
                dangerouslySetInnerHTML={{ __html: props.iconSvg }}
            />
        </span>
    );
};

export default LikeButton;
